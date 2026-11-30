package com.seiunstore.app.data;

import java.util.ArrayList;
import java.util.List;

public class Game {
    public long id;
    public String judul;
    public String deskripsi;
    public String link;
    public String coverPath;
    public String os;
    public String prosesor;
    public String gpu;
    public String memori;
    public String penyimpanan;
    public long createdAt;

    /** Nama kategori digabung, contoh: "Action, Puzzle" (hasil query). */
    public String kategoriText;

    /** Id kategori yang dipilih (dipakai saat simpan / edit). */
    public List<Long> kategoriIds = new ArrayList<>();
}
