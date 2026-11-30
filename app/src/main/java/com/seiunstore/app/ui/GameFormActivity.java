package com.seiunstore.app.ui;

import android.os.Bundle;
import android.util.Patterns;
import android.view.View;
import android.widget.CheckBox;
import android.widget.EditText;
import android.widget.ImageView;
import android.widget.TextView;
import android.widget.Toast;

import androidx.activity.result.ActivityResultLauncher;
import androidx.activity.result.contract.ActivityResultContracts;
import androidx.appcompat.app.AppCompatActivity;

import com.google.android.material.chip.ChipGroup;
import com.seiunstore.app.R;
import com.seiunstore.app.data.DatabaseHelper;
import com.seiunstore.app.data.Game;
import com.seiunstore.app.data.Kategori;
import com.seiunstore.app.util.ImageUtil;

import java.io.IOException;
import java.util.List;

/** Form Tambah Game (tanpa extra) dan Ubah Game (dengan EXTRA_GAME_ID). */
public class GameFormActivity extends AppCompatActivity {

    public static final String EXTRA_GAME_ID = "game_id";
    private static final String STATE_NEW_COVER = "new_cover";

    private DatabaseHelper db;
    private long gameId = -1;

    private EditText etJudul, etDeskripsi, etLink, etOs, etProsesor, etGpu, etMemori, etPenyimpanan;
    private ChipGroup cgKategori;
    private ImageView ivCover;
    private TextView tvCoverHint;

    private String currentCoverPath; // cover yang tersimpan di database
    private String newCoverPath;     // cover baru yang dipilih, belum disimpan
    private boolean saved = false;

    private final ActivityResultLauncher<String> imagePicker =
            registerForActivityResult(new ActivityResultContracts.GetContent(), uri -> {
                if (uri == null) return;
                try {
                    String path = ImageUtil.saveCover(this, uri);
                    ImageUtil.deleteFile(newCoverPath); // buang pilihan sebelumnya yang belum disimpan
                    newCoverPath = path;
                    showCover(path);
                } catch (IOException e) {
                    Toast.makeText(this, "Gagal memuat gambar: " + e.getMessage(),
                            Toast.LENGTH_SHORT).show();
                }
            });

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_game_form);
        db = DatabaseHelper.getInstance(this);

        etJudul = findViewById(R.id.et_judul);
        etDeskripsi = findViewById(R.id.et_deskripsi);
        etLink = findViewById(R.id.et_link);
        etOs = findViewById(R.id.et_os);
        etProsesor = findViewById(R.id.et_prosesor);
        etGpu = findViewById(R.id.et_gpu);
        etMemori = findViewById(R.id.et_memori);
        etPenyimpanan = findViewById(R.id.et_penyimpanan);
        cgKategori = findViewById(R.id.cg_kategori);
        ivCover = findViewById(R.id.iv_cover);
        tvCoverHint = findViewById(R.id.tv_cover_hint);

        gameId = getIntent().getLongExtra(EXTRA_GAME_ID, -1);
        Game existing = gameId != -1 ? db.getGameById(gameId) : null;

        buildKategoriChips(existing);

        if (existing != null && savedInstanceState == null) {
            ((TextView) findViewById(R.id.tv_title)).setText("EDIT GAME");
            etJudul.setText(existing.judul);
            etDeskripsi.setText(existing.deskripsi);
            etLink.setText(existing.link);
            etOs.setText(existing.os);
            etProsesor.setText(existing.prosesor);
            etGpu.setText(existing.gpu);
            etMemori.setText(existing.memori);
            etPenyimpanan.setText(existing.penyimpanan);
        } else if (existing != null) {
            ((TextView) findViewById(R.id.tv_title)).setText("EDIT GAME");
        }
        if (existing != null) {
            currentCoverPath = existing.coverPath;
            showCover(currentCoverPath);
        }

        if (savedInstanceState != null) {
            newCoverPath = savedInstanceState.getString(STATE_NEW_COVER);
            if (newCoverPath != null) showCover(newCoverPath);
        }

        findViewById(R.id.fl_cover).setOnClickListener(v -> imagePicker.launch("image/*"));
        findViewById(R.id.btn_simpan).setOnClickListener(v -> save());
        findViewById(R.id.btn_batal).setOnClickListener(v -> finish());
    }

    private void buildKategoriChips(Game existing) {
        List<Kategori> list = db.getAllKategori();
        findViewById(R.id.tv_kategori_empty).setVisibility(list.isEmpty() ? View.VISIBLE : View.GONE);
        for (Kategori k : list) {
            CheckBox cb = (CheckBox) getLayoutInflater()
                    .inflate(R.layout.item_chip_check, cgKategori, false);
            cb.setText(k.nama);
            cb.setTag(k.id);
            if (existing != null && existing.kategoriIds.contains(k.id)) cb.setChecked(true);
            cgKategori.addView(cb);
        }
    }

    private void showCover(String path) {
        boolean ok = ImageUtil.load(ivCover, path, 800);
        tvCoverHint.setVisibility(ok ? View.GONE : View.VISIBLE);
    }

    private void save() {
        String judul = etJudul.getText().toString().trim();
        String link = etLink.getText().toString().trim();
        String os = etOs.getText().toString().trim();

        if (judul.isEmpty()) {
            etJudul.setError("Judul game wajib diisi");
            etJudul.requestFocus();
            return;
        }
        if (!link.isEmpty()) {
            if (!link.matches("(?i)^https?://.*")) link = "https://" + link;
            if (!Patterns.WEB_URL.matcher(link).matches()) {
                etLink.setError("Link tidak valid (contoh: https://namamu.itch.io/game)");
                etLink.requestFocus();
                return;
            }
        }
        if (os.isEmpty()) {
            etOs.setError("Sistem operasi wajib diisi");
            etOs.requestFocus();
            return;
        }

        Game g = new Game();
        g.id = gameId;
        g.judul = judul;
        g.deskripsi = etDeskripsi.getText().toString().trim();
        g.link = link;
        g.os = os;
        g.prosesor = etProsesor.getText().toString().trim();
        g.gpu = etGpu.getText().toString().trim();
        g.memori = etMemori.getText().toString().trim();
        g.penyimpanan = etPenyimpanan.getText().toString().trim();
        g.coverPath = newCoverPath != null ? newCoverPath : currentCoverPath;

        for (int i = 0; i < cgKategori.getChildCount(); i++) {
            View child = cgKategori.getChildAt(i);
            if (child instanceof CheckBox && ((CheckBox) child).isChecked()) {
                g.kategoriIds.add((Long) child.getTag());
            }
        }

        if (gameId == -1) {
            db.insertGame(g);
        } else {
            db.updateGame(g);
            if (newCoverPath != null) ImageUtil.deleteFile(currentCoverPath); // cover lama diganti
        }

        saved = true;
        Toast.makeText(this, "Game berhasil disimpan", Toast.LENGTH_SHORT).show();
        finish();
    }

    @Override
    protected void onSaveInstanceState(Bundle outState) {
        super.onSaveInstanceState(outState);
        outState.putString(STATE_NEW_COVER, newCoverPath);
    }

    @Override
    protected void onDestroy() {
        super.onDestroy();
        // Batal / keluar tanpa simpan: hapus file cover baru yang sudah terlanjur disalin.
        if (!saved && !isChangingConfigurations()) {
            ImageUtil.deleteFile(newCoverPath);
        }
    }
}
