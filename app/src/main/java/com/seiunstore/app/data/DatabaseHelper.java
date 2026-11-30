package com.seiunstore.app.data;

import android.content.ContentValues;
import android.content.Context;
import android.database.Cursor;
import android.database.DatabaseUtils;
import android.database.sqlite.SQLiteConstraintException;
import android.database.sqlite.SQLiteDatabase;
import android.database.sqlite.SQLiteOpenHelper;

import com.seiunstore.app.util.ImageUtil;
import com.seiunstore.app.util.PasswordUtil;

import java.util.ArrayList;
import java.util.List;

public class DatabaseHelper extends SQLiteOpenHelper {

    private static final String DB_NAME = "seiunstore.db";
    private static final int DB_VERSION = 1;

    private static DatabaseHelper instance;

    public static synchronized DatabaseHelper getInstance(Context context) {
        if (instance == null) {
            instance = new DatabaseHelper(context.getApplicationContext());
        }
        return instance;
    }

    private DatabaseHelper(Context context) {
        super(context, DB_NAME, null, DB_VERSION);
    }

    @Override
    public void onConfigure(SQLiteDatabase db) {
        super.onConfigure(db);
        db.setForeignKeyConstraintsEnabled(true);
    }

    @Override
    public void onCreate(SQLiteDatabase db) {
        db.execSQL("CREATE TABLE users ("
                + "id INTEGER PRIMARY KEY AUTOINCREMENT,"
                + "nama TEXT NOT NULL,"
                + "email TEXT NOT NULL UNIQUE,"
                + "password_hash TEXT NOT NULL,"
                + "salt TEXT NOT NULL)");

        db.execSQL("CREATE TABLE kategori ("
                + "id INTEGER PRIMARY KEY AUTOINCREMENT,"
                + "nama TEXT NOT NULL UNIQUE COLLATE NOCASE)");

        db.execSQL("CREATE TABLE game ("
                + "id INTEGER PRIMARY KEY AUTOINCREMENT,"
                + "judul TEXT NOT NULL,"
                + "deskripsi TEXT,"
                + "link TEXT,"
                + "cover_path TEXT,"
                + "os TEXT,"
                + "prosesor TEXT,"
                + "gpu TEXT,"
                + "memori TEXT,"
                + "penyimpanan TEXT,"
                + "created_at INTEGER NOT NULL)");

        db.execSQL("CREATE TABLE game_kategori ("
                + "game_id INTEGER NOT NULL,"
                + "kategori_id INTEGER NOT NULL,"
                + "PRIMARY KEY (game_id, kategori_id),"
                + "FOREIGN KEY (game_id) REFERENCES game(id) ON DELETE CASCADE,"
                + "FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE)");

        // Kategori awal sesuai desain Figma
        for (String nama : new String[]{"Action", "Adventure", "Horror", "Puzzle"}) {
            ContentValues cv = new ContentValues();
            cv.put("nama", nama);
            db.insert("kategori", null, cv);
        }
    }

    @Override
    public void onUpgrade(SQLiteDatabase db, int oldVersion, int newVersion) {
        // Belum ada migrasi (versi 1).
    }

    // =====================================================================
    // USER  (registrasi & login)
    // =====================================================================

    /** @return true jika berhasil, false jika email sudah terdaftar. */
    public boolean registerUser(String nama, String email, String password) {
        String salt = PasswordUtil.newSalt();
        ContentValues cv = new ContentValues();
        cv.put("nama", nama.trim());
        cv.put("email", email.trim().toLowerCase());
        cv.put("salt", salt);
        cv.put("password_hash", PasswordUtil.hash(password, salt));
        try {
            getWritableDatabase().insertOrThrow("users", null, cv);
            return true;
        } catch (SQLiteConstraintException e) {
            return false;
        }
    }

    /** @return User jika email & password cocok, selain itu null. */
    public User loginUser(String email, String password) {
        SQLiteDatabase db = getReadableDatabase();
        try (Cursor c = db.query("users", null, "email = ?",
                new String[]{email.trim().toLowerCase()}, null, null, null)) {
            if (!c.moveToFirst()) return null;
            String salt = c.getString(c.getColumnIndexOrThrow("salt"));
            String hash = c.getString(c.getColumnIndexOrThrow("password_hash"));
            if (!hash.equals(PasswordUtil.hash(password, salt))) return null;

            User u = new User();
            u.id = c.getLong(c.getColumnIndexOrThrow("id"));
            u.nama = c.getString(c.getColumnIndexOrThrow("nama"));
            u.email = c.getString(c.getColumnIndexOrThrow("email"));
            return u;
        }
    }

    public long countUser() {
        return DatabaseUtils.queryNumEntries(getReadableDatabase(), "users");
    }

    // =====================================================================
    // KATEGORI
    // =====================================================================

    public List<Kategori> getAllKategori() {
        List<Kategori> list = new ArrayList<>();
        try (Cursor c = getReadableDatabase().query("kategori", null, null, null,
                null, null, "nama COLLATE NOCASE ASC")) {
            while (c.moveToNext()) {
                list.add(new Kategori(
                        c.getLong(c.getColumnIndexOrThrow("id")),
                        c.getString(c.getColumnIndexOrThrow("nama"))));
            }
        }
        return list;
    }

    /** @return true jika berhasil, false jika nama kategori sudah ada. */
    public boolean insertKategori(String nama) {
        ContentValues cv = new ContentValues();
        cv.put("nama", nama.trim());
        return getWritableDatabase()
                .insertWithOnConflict("kategori", null, cv, SQLiteDatabase.CONFLICT_IGNORE) != -1;
    }

    /** @return true jika berhasil, false jika nama bentrok dengan kategori lain. */
    public boolean updateKategori(long id, String nama) {
        ContentValues cv = new ContentValues();
        cv.put("nama", nama.trim());
        try {
            return getWritableDatabase().update("kategori", cv, "id = ?",
                    new String[]{String.valueOf(id)}) > 0;
        } catch (SQLiteConstraintException e) {
            return false;
        }
    }

    public void deleteKategori(long id) {
        getWritableDatabase().delete("kategori", "id = ?", new String[]{String.valueOf(id)});
    }

    public long countKategori() {
        return DatabaseUtils.queryNumEntries(getReadableDatabase(), "kategori");
    }

    // =====================================================================
    // GAME (produk)
    // =====================================================================

    private static final String SELECT_GAME =
            "SELECT g.*, (SELECT group_concat(k.nama, ', ') FROM kategori k "
                    + "JOIN game_kategori gk ON gk.kategori_id = k.id "
                    + "WHERE gk.game_id = g.id) AS kategori_text FROM game g ";

    public long insertGame(Game g) {
        SQLiteDatabase db = getWritableDatabase();
        db.beginTransaction();
        try {
            ContentValues cv = toValues(g);
            cv.put("created_at", System.currentTimeMillis());
            long id = db.insertOrThrow("game", null, cv);
            saveGameKategori(db, id, g.kategoriIds);
            db.setTransactionSuccessful();
            return id;
        } finally {
            db.endTransaction();
        }
    }

    public void updateGame(Game g) {
        SQLiteDatabase db = getWritableDatabase();
        db.beginTransaction();
        try {
            db.update("game", toValues(g), "id = ?", new String[]{String.valueOf(g.id)});
            db.delete("game_kategori", "game_id = ?", new String[]{String.valueOf(g.id)});
            saveGameKategori(db, g.id, g.kategoriIds);
            db.setTransactionSuccessful();
        } finally {
            db.endTransaction();
        }
    }

    public void deleteGame(long id) {
        Game g = getGameById(id);
        getWritableDatabase().delete("game", "id = ?", new String[]{String.valueOf(id)});
        if (g != null) ImageUtil.deleteFile(g.coverPath);
    }

    public Game getGameById(long id) {
        SQLiteDatabase db = getReadableDatabase();
        Game g = null;
        try (Cursor c = db.rawQuery(SELECT_GAME + "WHERE g.id = ?", new String[]{String.valueOf(id)})) {
            if (c.moveToFirst()) g = mapGame(c);
        }
        if (g != null) {
            try (Cursor c = db.query("game_kategori", new String[]{"kategori_id"}, "game_id = ?",
                    new String[]{String.valueOf(id)}, null, null, null)) {
                while (c.moveToNext()) g.kategoriIds.add(c.getLong(0));
            }
        }
        return g;
    }

    /** Pencarian berdasarkan judul game atau nama kategori. Query kosong = semua game. */
    public List<Game> searchGames(String query) {
        List<Game> list = new ArrayList<>();
        String q = query == null ? "" : query.trim();
        String sql;
        String[] args;
        if (q.isEmpty()) {
            sql = SELECT_GAME + "ORDER BY g.created_at DESC, g.id DESC";
            args = null;
        } else {
            String like = "%" + q + "%";
            sql = SELECT_GAME + "WHERE g.judul LIKE ? OR EXISTS ("
                    + "SELECT 1 FROM game_kategori gk JOIN kategori k ON k.id = gk.kategori_id "
                    + "WHERE gk.game_id = g.id AND k.nama LIKE ?) "
                    + "ORDER BY g.created_at DESC, g.id DESC";
            args = new String[]{like, like};
        }
        try (Cursor c = getReadableDatabase().rawQuery(sql, args)) {
            while (c.moveToNext()) list.add(mapGame(c));
        }
        return list;
    }

    public List<Game> getRecentGames(int limit) {
        List<Game> list = new ArrayList<>();
        try (Cursor c = getReadableDatabase().rawQuery(
                SELECT_GAME + "ORDER BY g.created_at DESC, g.id DESC LIMIT " + limit, null)) {
            while (c.moveToNext()) list.add(mapGame(c));
        }
        return list;
    }

    public long countGame() {
        return DatabaseUtils.queryNumEntries(getReadableDatabase(), "game");
    }

    // ---------------------------------------------------------------------

    private void saveGameKategori(SQLiteDatabase db, long gameId, List<Long> kategoriIds) {
        for (Long kid : kategoriIds) {
            ContentValues cv = new ContentValues();
            cv.put("game_id", gameId);
            cv.put("kategori_id", kid);
            db.insertWithOnConflict("game_kategori", null, cv, SQLiteDatabase.CONFLICT_IGNORE);
        }
    }

    private ContentValues toValues(Game g) {
        ContentValues cv = new ContentValues();
        cv.put("judul", g.judul);
        cv.put("deskripsi", g.deskripsi);
        cv.put("link", g.link);
        cv.put("cover_path", g.coverPath);
        cv.put("os", g.os);
        cv.put("prosesor", g.prosesor);
        cv.put("gpu", g.gpu);
        cv.put("memori", g.memori);
        cv.put("penyimpanan", g.penyimpanan);
        return cv;
    }

    private Game mapGame(Cursor c) {
        Game g = new Game();
        g.id = c.getLong(c.getColumnIndexOrThrow("id"));
        g.judul = c.getString(c.getColumnIndexOrThrow("judul"));
        g.deskripsi = c.getString(c.getColumnIndexOrThrow("deskripsi"));
        g.link = c.getString(c.getColumnIndexOrThrow("link"));
        g.coverPath = c.getString(c.getColumnIndexOrThrow("cover_path"));
        g.os = c.getString(c.getColumnIndexOrThrow("os"));
        g.prosesor = c.getString(c.getColumnIndexOrThrow("prosesor"));
        g.gpu = c.getString(c.getColumnIndexOrThrow("gpu"));
        g.memori = c.getString(c.getColumnIndexOrThrow("memori"));
        g.penyimpanan = c.getString(c.getColumnIndexOrThrow("penyimpanan"));
        g.createdAt = c.getLong(c.getColumnIndexOrThrow("created_at"));
        g.kategoriText = c.getString(c.getColumnIndexOrThrow("kategori_text"));
        return g;
    }
}
