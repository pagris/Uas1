package com.seiunstore.app.ui;

import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.view.inputmethod.EditorInfo;
import android.widget.EditText;
import android.widget.FrameLayout;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.seiunstore.app.R;
import com.seiunstore.app.data.DatabaseHelper;
import com.seiunstore.app.data.Kategori;

import java.util.List;

public class KategoriFragment extends Fragment implements KategoriAdapter.Listener {

    private DatabaseHelper db;
    private KategoriAdapter adapter;
    private EditText etNama;
    private TextView tvEmpty;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        View v = inflater.inflate(R.layout.fragment_kategori, container, false);
        db = DatabaseHelper.getInstance(requireContext());

        etNama = v.findViewById(R.id.et_nama);
        tvEmpty = v.findViewById(R.id.tv_empty);
        RecyclerView rv = v.findViewById(R.id.rv_kategori);
        rv.setLayoutManager(new LinearLayoutManager(requireContext()));
        adapter = new KategoriAdapter(this);
        rv.setAdapter(adapter);

        v.findViewById(R.id.btn_tambah).setOnClickListener(x -> tambah());
        etNama.setOnEditorActionListener((tv, actionId, event) -> {
            if (actionId == EditorInfo.IME_ACTION_DONE) {
                tambah();
                return true;
            }
            return false;
        });
        return v;
    }

    @Override
    public void onResume() {
        super.onResume();
        load();
    }

    private void load() {
        List<Kategori> list = db.getAllKategori();
        adapter.setData(list);
        tvEmpty.setVisibility(list.isEmpty() ? View.VISIBLE : View.GONE);
    }

    private void tambah() {
        String nama = etNama.getText().toString().trim();
        if (nama.isEmpty()) {
            etNama.setError("Nama kategori wajib diisi");
            return;
        }
        if (db.insertKategori(nama)) {
            etNama.setText("");
            Toast.makeText(requireContext(), "Kategori ditambahkan", Toast.LENGTH_SHORT).show();
            load();
        } else {
            etNama.setError("Kategori sudah ada");
        }
    }

    // ---- KategoriAdapter.Listener ----

    @Override
    public void onEdit(Kategori kategori) {
        final EditText input = new EditText(requireContext());
        input.setText(kategori.nama);
        input.setSelection(input.getText().length());
        input.setSingleLine(true);

        FrameLayout wrap = new FrameLayout(requireContext());
        int pad = (int) (20 * getResources().getDisplayMetrics().density);
        wrap.setPadding(pad, pad / 2, pad, 0);
        wrap.addView(input);

        new AlertDialog.Builder(requireContext())
                .setTitle("Ubah kategori")
                .setView(wrap)
                .setNegativeButton("Batal", null)
                .setPositiveButton("Simpan", (d, w) -> {
                    String nama = input.getText().toString().trim();
                    if (nama.isEmpty()) {
                        Toast.makeText(requireContext(), "Nama tidak boleh kosong",
                                Toast.LENGTH_SHORT).show();
                    } else if (db.updateKategori(kategori.id, nama)) {
                        Toast.makeText(requireContext(), "Kategori diubah",
                                Toast.LENGTH_SHORT).show();
                        load();
                    } else {
                        Toast.makeText(requireContext(), "Nama kategori sudah dipakai",
                                Toast.LENGTH_SHORT).show();
                    }
                })
                .show();
    }

    @Override
    public void onDelete(Kategori kategori) {
        new AlertDialog.Builder(requireContext())
                .setTitle("Hapus kategori")
                .setMessage("Hapus kategori “" + kategori.nama
                        + "”? Game yang memakai kategori ini tidak ikut terhapus.")
                .setNegativeButton("Batal", null)
                .setPositiveButton("Hapus", (d, w) -> {
                    db.deleteKategori(kategori.id);
                    Toast.makeText(requireContext(), "Kategori dihapus", Toast.LENGTH_SHORT).show();
                    load();
                })
                .show();
    }
}
