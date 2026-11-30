package com.seiunstore.app.ui;

import android.content.Context;
import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.view.inputmethod.EditorInfo;
import android.view.inputmethod.InputMethodManager;
import android.widget.EditText;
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
import com.seiunstore.app.data.Game;

import java.util.List;

public class GameListFragment extends Fragment implements GameAdapter.Listener {

    private DatabaseHelper db;
    private GameAdapter adapter;
    private EditText etSearch;
    private TextView tvEmpty;

    @Nullable
    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, @Nullable ViewGroup container,
                             @Nullable Bundle savedInstanceState) {
        View v = inflater.inflate(R.layout.fragment_game_list, container, false);
        db = DatabaseHelper.getInstance(requireContext());

        etSearch = v.findViewById(R.id.et_search);
        tvEmpty = v.findViewById(R.id.tv_empty);
        RecyclerView rv = v.findViewById(R.id.rv_game);
        rv.setLayoutManager(new LinearLayoutManager(requireContext()));
        adapter = new GameAdapter(this);
        rv.setAdapter(adapter);

        v.findViewById(R.id.btn_tambah).setOnClickListener(x ->
                startActivity(new Intent(requireContext(), GameFormActivity.class)));

        v.findViewById(R.id.btn_cari).setOnClickListener(x -> {
            hideKeyboard();
            load();
        });
        etSearch.setOnEditorActionListener((tv, actionId, event) -> {
            if (actionId == EditorInfo.IME_ACTION_SEARCH) {
                hideKeyboard();
                load();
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
        List<Game> list = db.searchGames(etSearch.getText().toString());
        adapter.setData(list);
        tvEmpty.setVisibility(list.isEmpty() ? View.VISIBLE : View.GONE);
    }

    private void hideKeyboard() {
        InputMethodManager imm = (InputMethodManager)
                requireContext().getSystemService(Context.INPUT_METHOD_SERVICE);
        if (imm != null) imm.hideSoftInputFromWindow(etSearch.getWindowToken(), 0);
    }

    // ---- GameAdapter.Listener ----

    @Override
    public void onClick(Game game) {
        Intent i = new Intent(requireContext(), GameDetailActivity.class);
        i.putExtra(GameDetailActivity.EXTRA_GAME_ID, game.id);
        startActivity(i);
    }

    @Override
    public void onEdit(Game game) {
        Intent i = new Intent(requireContext(), GameFormActivity.class);
        i.putExtra(GameFormActivity.EXTRA_GAME_ID, game.id);
        startActivity(i);
    }

    @Override
    public void onDelete(Game game) {
        new AlertDialog.Builder(requireContext())
                .setTitle("Hapus game")
                .setMessage("Hapus “" + game.judul + "”? Data tidak bisa dikembalikan.")
                .setNegativeButton("Batal", null)
                .setPositiveButton("Hapus", (d, w) -> {
                    db.deleteGame(game.id);
                    Toast.makeText(requireContext(), "Game dihapus", Toast.LENGTH_SHORT).show();
                    load();
                })
                .show();
    }
}
