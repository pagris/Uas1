package com.seiunstore.app.ui;

import android.os.Bundle;
import android.util.Patterns;
import android.widget.EditText;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.seiunstore.app.R;
import com.seiunstore.app.data.DatabaseHelper;

public class RegisterActivity extends AppCompatActivity {

    private EditText etNama, etEmail, etPassword, etKonfirmasi;
    private DatabaseHelper db;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_register);
        db = DatabaseHelper.getInstance(this);

        etNama = findViewById(R.id.et_nama);
        etEmail = findViewById(R.id.et_email);
        etPassword = findViewById(R.id.et_password);
        etKonfirmasi = findViewById(R.id.et_konfirmasi);

        findViewById(R.id.tv_back).setOnClickListener(v -> finish());
        findViewById(R.id.tv_to_login).setOnClickListener(v -> finish());
        findViewById(R.id.btn_register).setOnClickListener(v -> doRegister());
    }

    private void doRegister() {
        String nama = etNama.getText().toString().trim();
        String email = etEmail.getText().toString().trim();
        String password = etPassword.getText().toString();
        String konfirmasi = etKonfirmasi.getText().toString();

        if (nama.isEmpty()) {
            etNama.setError("Nama wajib diisi");
            etNama.requestFocus();
            return;
        }
        if (!Patterns.EMAIL_ADDRESS.matcher(email).matches()) {
            etEmail.setError("Format email tidak valid");
            etEmail.requestFocus();
            return;
        }
        if (password.length() < 8) {
            etPassword.setError("Password minimal 8 karakter");
            etPassword.requestFocus();
            return;
        }
        if (!password.equals(konfirmasi)) {
            etKonfirmasi.setError("Konfirmasi password tidak sama");
            etKonfirmasi.requestFocus();
            return;
        }

        if (db.registerUser(nama, email, password)) {
            Toast.makeText(this, "Registrasi berhasil, silakan masuk", Toast.LENGTH_SHORT).show();
            finish();
        } else {
            etEmail.setError("Email sudah terdaftar");
            etEmail.requestFocus();
        }
    }
}
