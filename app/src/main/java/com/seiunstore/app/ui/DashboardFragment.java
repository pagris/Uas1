package com.seiunstore.app.ui;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.fragment.app.Fragment;

import com.seiunstore.app.R;
import com.seiunstore.app.data.DatabaseHelper;
import com.seiunstore.app.data.Game;
import com.seiunstore.app.util.ImageUtil;

import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.List;
import java.util.Locale;

public class DashboardFragment extends Fragment {

    private TextView tvTotalGame, tvTotalKategori, tvTotalUser, tvEmpty;
    private LinearLayout llRecent;
    private DatabaseHelper db;
    private final SimpleDateFormat dateFormat =
            new SimpleDateFormat("dd MMM yyyy", new Locale("id", "ID"));

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        View v = inflater.inflate(R.layout.fragment_dashboard, container, false);
        db = DatabaseHelper.getInstance(requireContext());

        tvTotalGame = v.findViewById(R.id.tv_total_game);
        tvTotalKategori = v.findViewById(R.id.tv_total_kategori);
        tvTotalUser = v.findViewById(R.id.tv_total_user);
        tvEmpty = v.findViewById(R.id.tv_empty);
        llRecent = v.findViewById(R.id.ll_recent);

        v.findViewById(R.id.btn_tambah).setOnClickListener(x ->
                startActivity(new Intent(requireContext(), GameFormActivity.class)));
        return v;
    }

    @Override
    public void onResume() {
        super.onResume();
        tvTotalGame.setText(String.valueOf(db.countGame()));
        tvTotalKategori.setText(String.valueOf(db.countKategori()));
        tvTotalUser.setText(String.valueOf(db.countUser()));

        llRecent.removeAllViews();
        List<Game> recent = db.getRecentGames(5);
        tvEmpty.setVisibility(recent.isEmpty() ? View.VISIBLE : View.GONE);

        LayoutInflater inflater = LayoutInflater.from(requireContext());
        for (Game g : recent) {
            View item = inflater.inflate(R.layout.item_game_mini, llRecent, false);
            ImageView iv = item.findViewById(R.id.iv_cover);
            ImageUtil.load(iv, g.coverPath, 200);
            TextView tvKategori = item.findViewById(R.id.tv_kategori);
            tvKategori.setText(g.kategoriText == null ? "TANPA KATEGORI" : g.kategoriText);
            ((TextView) item.findViewById(R.id.tv_judul)).setText(g.judul);
            ((TextView) item.findViewById(R.id.tv_tanggal))
                    .setText(dateFormat.format(new Date(g.createdAt)));

            final long id = g.id;
            item.setOnClickListener(x -> {
                Intent i = new Intent(requireContext(), GameDetailActivity.class);
                i.putExtra(GameDetailActivity.EXTRA_GAME_ID, id);
                startActivity(i);
            });
            llRecent.addView(item);
        }
    }
}
