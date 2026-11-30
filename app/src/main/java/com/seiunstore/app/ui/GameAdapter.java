package com.seiunstore.app.ui;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.seiunstore.app.R;
import com.seiunstore.app.data.Game;
import com.seiunstore.app.util.ImageUtil;

import java.util.ArrayList;
import java.util.List;

public class GameAdapter extends RecyclerView.Adapter<GameAdapter.VH> {

    public interface Listener {
        void onClick(Game game);

        void onEdit(Game game);

        void onDelete(Game game);
    }

    private final List<Game> data = new ArrayList<>();
    private final Listener listener;

    public GameAdapter(Listener listener) {
        this.listener = listener;
    }

    public void setData(List<Game> items) {
        data.clear();
        data.addAll(items);
        notifyDataSetChanged();
    }

    @NonNull
    @Override
    public VH onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View v = LayoutInflater.from(parent.getContext()).inflate(R.layout.item_game, parent, false);
        return new VH(v);
    }

    @Override
    public void onBindViewHolder(@NonNull VH h, int position) {
        Game g = data.get(position);
        h.tvJudul.setText(g.judul);
        h.tvKategori.setText(g.kategoriText == null ? "Tanpa kategori" : g.kategoriText);
        h.tvLink.setText(g.link == null || g.link.isEmpty() ? "Link belum diisi" : g.link);
        ImageUtil.load(h.ivCover, g.coverPath, 240);

        h.itemView.setOnClickListener(v -> listener.onClick(g));
        h.btnUbah.setOnClickListener(v -> listener.onEdit(g));
        h.btnHapus.setOnClickListener(v -> listener.onDelete(g));
    }

    @Override
    public int getItemCount() {
        return data.size();
    }

    static class VH extends RecyclerView.ViewHolder {
        final ImageView ivCover;
        final TextView tvJudul, tvKategori, tvLink;
        final View btnUbah, btnHapus;

        VH(@NonNull View itemView) {
            super(itemView);
            ivCover = itemView.findViewById(R.id.iv_cover);
            tvJudul = itemView.findViewById(R.id.tv_judul);
            tvKategori = itemView.findViewById(R.id.tv_kategori);
            tvLink = itemView.findViewById(R.id.tv_link);
            btnUbah = itemView.findViewById(R.id.btn_ubah);
            btnHapus = itemView.findViewById(R.id.btn_hapus);
        }
    }
}
