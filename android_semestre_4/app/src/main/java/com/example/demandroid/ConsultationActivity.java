package com.example.demandroid;

import android.app.AlertDialog;
import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;

import java.util.ArrayList;

public class ConsultationActivity extends AppCompatActivity {

    TextView texteHeader;
    TextView nom;
    TextView prenom;
    TextView tel;
    TextView mail;

    private ArrayList<String> info;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_consultation);
        texteHeader = findViewById(R.id.texteHeader);
        nom = findViewById(R.id.nom);
        prenom = findViewById(R.id.prenom);
        tel = findViewById(R.id.tel);
        mail = findViewById(R.id.mail);
        info = getIntent().getStringArrayListExtra("info");
        if (info == null) {
            texteHeader.setText("test");
        } else {
            texteHeader.setText(info.get(3));
            nom.setText(getResources().getString(R.string.consultation_PlaceHolderNom, info.get(1)));
            prenom.setText(getResources().getString(R.string.consultation_PlaceHolderPrenom, info.get(2)));
            tel.setText(getResources().getString(R.string.consultation_PlaceHolderTelephone, info.get(4)));
            mail.setText(getResources().getString(R.string.consultation_PlaceHolderEmail, info.get(5)));
        }
    }

    public void deconnexion(View view) {
        finish();
    }

    public void signaler(View view) {
        Intent intention = new Intent(ConsultationActivity.this, SignalementActivity.class);
        intention.putExtra("info",info);
        // lancement de l'activité secondaire via l'intention préalablement créée
        startActivity(intention);
        finish();
    }

    public void consulterDemandes(View view) {
        Intent intention = new Intent(ConsultationActivity.this, GestionDemandes.class);
        intention.putExtra("info",info);
        // lancement de l'activité secondaire via l'intention préalablement créée
        startActivity(intention);
        finish();
    }

    public void attestation(View view) {
        new AlertDialog.Builder(this)
                .setTitle(R.string.titre_attestation)
                .setMessage(getResources().getString(R.string.attestation_texte,info.get(5)))
                .setPositiveButton(R.string.oui, null)
                .setNegativeButton(R.string.non, null)
                .show();
    }
}
