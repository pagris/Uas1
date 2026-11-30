package com.seiunstore.app.util;

import android.content.Context;
import android.graphics.Bitmap;
import android.graphics.BitmapFactory;
import android.net.Uri;
import android.widget.ImageView;

import java.io.File;
import java.io.FileOutputStream;
import java.io.IOException;
import java.io.InputStream;

public final class ImageUtil {

    private ImageUtil() {
    }

    /**
     * Menyalin gambar pilihan user ke penyimpanan internal aplikasi
     * (diperkecil maks ~1280px, JPEG) dan mengembalikan path file-nya.
     */
    public static String saveCover(Context context, Uri uri) throws IOException {
        BitmapFactory.Options bounds = new BitmapFactory.Options();
        bounds.inJustDecodeBounds = true;
        try (InputStream in = context.getContentResolver().openInputStream(uri)) {
            if (in == null) throw new IOException("Gambar tidak dapat dibuka");
            BitmapFactory.decodeStream(in, null, bounds);
        }

        BitmapFactory.Options opts = new BitmapFactory.Options();
        opts.inSampleSize = sampleSize(bounds.outWidth, bounds.outHeight, 1280);
        Bitmap bmp;
        try (InputStream in = context.getContentResolver().openInputStream(uri)) {
            if (in == null) throw new IOException("Gambar tidak dapat dibuka");
            bmp = BitmapFactory.decodeStream(in, null, opts);
        }
        if (bmp == null) throw new IOException("File bukan gambar yang valid");

        File dir = new File(context.getFilesDir(), "covers");
        if (!dir.exists() && !dir.mkdirs()) throw new IOException("Gagal membuat folder cover");
        File file = new File(dir, "cover_" + System.currentTimeMillis() + ".jpg");
        try (FileOutputStream out = new FileOutputStream(file)) {
            bmp.compress(Bitmap.CompressFormat.JPEG, 85, out);
        } finally {
            bmp.recycle();
        }
        return file.getAbsolutePath();
    }

    /** Menampilkan gambar dari path. Mengembalikan false jika tidak ada gambar. */
    public static boolean load(ImageView view, String path, int reqSize) {
        if (path == null || path.isEmpty() || !new File(path).exists()) {
            view.setImageDrawable(null);
            return false;
        }
        BitmapFactory.Options bounds = new BitmapFactory.Options();
        bounds.inJustDecodeBounds = true;
        BitmapFactory.decodeFile(path, bounds);

        BitmapFactory.Options opts = new BitmapFactory.Options();
        opts.inSampleSize = sampleSize(bounds.outWidth, bounds.outHeight, reqSize);
        Bitmap bmp = BitmapFactory.decodeFile(path, opts);
        view.setImageBitmap(bmp);
        return bmp != null;
    }

    public static void deleteFile(String path) {
        if (path == null || path.isEmpty()) return;
        File f = new File(path);
        if (f.exists()) //noinspection ResultOfMethodCallIgnored
            f.delete();
    }

    private static int sampleSize(int w, int h, int req) {
        int sample = 1;
        int max = Math.max(w, h);
        while (max / (sample * 2) >= req) {
            sample *= 2;
        }
        return sample;
    }
}
