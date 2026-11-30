package com.seiunstore.app.util;

import android.content.Context;
import android.content.SharedPreferences;

public class SessionManager {
    private static final String PREF = "seiunstore_session";
    private static final String KEY_ID = "user_id";
    private static final String KEY_NAMA = "user_nama";

    private final SharedPreferences prefs;

    public SessionManager(Context context) {
        prefs = context.getApplicationContext().getSharedPreferences(PREF, Context.MODE_PRIVATE);
    }

    public void login(long id, String nama) {
        prefs.edit().putLong(KEY_ID, id).putString(KEY_NAMA, nama).apply();
    }

    public void logout() {
        prefs.edit().clear().apply();
    }

    public boolean isLoggedIn() {
        return prefs.getLong(KEY_ID, -1) != -1;
    }

    public String getNama() {
        return prefs.getString(KEY_NAMA, "");
    }
}
