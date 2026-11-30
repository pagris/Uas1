package com.seiunstore.app.ui;

import android.content.ActivityNotFoundException;
import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.google.android.material.chip.ChipGroup;
import com.seiunstore.app.R;
import com.seiunstore.app.data.DatabaseHelper;
import com.seiunstore.app.data.Game;
import com.seiunstore.app.util.ImageUtil;

/** Detail game + tombol untuk membuka link itch.io / GitHub. */
public class GameDetailActivity extends AppCompatActivity {

    public static final String EXTRA_GAME_ID = "game_id";

    private DatabaseHelper db;
    private long gameId;

    private ImageView ivCover;
    private TextView tvPlaceholder, tvJudul, tvOs, tvProsesor, tvGpu, tvMemori, tvPenyimpanan, tvDeskripsi;
    private ChipGroup cgKategori;
    private Button btnLink;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_game_detail);
        db = DatabaseHelper.getInstance(this);
        gameId = getIntent().getLongExtra(EXTRA_GAME_ID, -1);

        ivCover = findViewById(R.id.iv_cover);
        tvPlaceholder = findViewById(R.id.tv_cover_placeholder);
        tvJudul = findViewById(R.id.tv_judul);
        cgKategori = findViewById(R.id.cg_kategori);
        btnLink = findViewById(R.id.btn_buka_link);
        tvOs = findViewById(R.id.tv_os);
        tvProsesor = findViewById(R.id.tv_prosesor);
        tvGpu = findViewById(R.id.tv_gpu);
        tvMemori = findViewById(R.id.tv_memori);
        tvPenyimpanan = findViewById(R.id.tv_penyimpanan);
        tvDeskripsi = findViewById(R.id.tv_deskripsi);

        findViewById(R.id.tv_back).setOnClickListener(v -> finish());
    }

    @Override
    protected void onResume() {
        super.onResume();
        Game g = db.getGameById(gameId);
        if (g == null) { // mis. sudah dihapus
            finish();
            return;
        }
        bind(g);
    }

    private void bind(Game g) {
        tvJudul.setText(g.judul);
        boolean hasCover = ImageUtil.load(ivCover, g.coverPath, 1000);
        tvPlaceholder.setVisibility(hasCover ? View.GONE : View.VISIBLE);

        cgKategori.removeAllViews();
        if (g.kategoriText != null && !g.kategoriText.isEmpty()) {
            for (String nama : g.kategoriText.split(", ")) {
                TextView chip = (TextView) LayoutInflater.from(this)
                        .inflate(R.layout.item_chip_label, cgKategori, false);
                chip.setText(nama);
                cgKategori.addView(chip);
            }
        }

        tvOs.setText(orDash(g.os));
        tvProsesor.setText(orDash(g.prosesor));
        tvGpu.setText(orDash(g.gpu));
        tvMemori.setText(orDash(g.memori));
        tvPenyimpanan.setText(orDash(g.penyimpanan));
        tvDeskripsi.setText(g.deskripsi == null || g.deskripsi.isEmpty()
                ? "Belum ada deskripsi." : g.deskripsi);

        final String link = g.link == null ? "" : g.link.trim();
        if (link.isEmpty()) {
            btnLink.setText("Link belum tersedia");
            btnLink.setEnabled(false);
            btnLink.setAlpha(0.4f);
        } else {
            String lower = link.toLowerCase();
            if (lower.contains("github")) {
                btnLink.setText("Buka di GitHub");
            } else if (lower.contains("itch.io")) {
                btnLink.setText("Mainkan di itch.io");
            } else {
                btnLink.setText("Buka link game");
            }
            btnLink.setEnabled(true);
            btnLink.setAlpha(1f);
            btnLink.setOnClickListener(v -> openLink(link));
        }
    }

    private void openLink(String link) {
        try {
            startActivity(new Intent(Intent.ACTION_VIEW, Uri.parse(link)));
        } catch (ActivityNotFoundException e) {
            Toast.makeText(this, "Tidak ada aplikasi browser untuk membuka link", Toast.LENGTH_SHORT).show();
        }
    }

    private static String orDash(String s) {
        return s == null || s.trim().isEmpty() ? "-" : s;
    }
}
