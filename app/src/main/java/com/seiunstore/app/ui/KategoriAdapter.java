package com.seiunstore.app.ui;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.seiunstore.app.R;
import com.seiunstore.app.data.Kategori;

import java.util.ArrayList;
import java.util.List;

public class KategoriAdapter extends RecyclerView.Adapter<KategoriAdapter.VH> {

    public interface Listener {
        void onEdit(Kategori kategori);

        void onDelete(Kategori kategori);
    }

    private final List<Kategori> data = new ArrayList<>();
    private final Listener listener;

    public KategoriAdapter(Listener listener) {
        this.listener = listener;
    }

    public void setData(List<Kategori> items) {
        data.clear();
        data.addAll(items);
        notifyDataSetChanged();
    }

    @NonNull
    @Override
    public VH onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View v = LayoutInflater.from(parent.getContext())
                .inflate(R.layout.item_kategori, parent, false);
        return new VH(v);
    }

    @Override
    public void onBindViewHolder(@NonNull VH h, int position) {
        Kategori k = data.get(position);
        h.tvNama.setText(k.nama);
        h.btnUbah.setOnClickListener(v -> listener.onEdit(k));
        h.btnHapus.setOnClickListener(v -> listener.onDelete(k));
    }

    @Override
    public int getItemCount() {
        return data.size();
    }

    static class VH extends RecyclerView.ViewHolder {
        final TextView tvNama;
        final View btnUbah, btnHapus;

        VH(@NonNull View itemView) {
            super(itemView);
            tvNama = itemView.findViewById(R.id.tv_nama);
            btnUbah = itemView.findViewById(R.id.btn_ubah);
            btnHapus = itemView.findViewById(R.id.btn_hapus);
        }
    }
}
