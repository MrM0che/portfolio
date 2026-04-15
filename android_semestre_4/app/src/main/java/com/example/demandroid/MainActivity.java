package com.example.demandroid;

import androidx.appcompat.app.AppCompatActivity;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.EditText;
import android.widget.TextView;
import android.widget.Toast;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.HurlStack;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.io.IOException;
import java.io.UnsupportedEncodingException;
import java.net.HttpURLConnection;
import java.net.InetSocketAddress;
import java.net.Proxy;
import java.net.URL;
import java.net.URLEncoder;
import java.util.ArrayList;
import java.util.HashMap;

public class MainActivity extends AppCompatActivity {

    public static final String URL = "http://10.0.2.2/SAE_API/src/api/connexion";

    private EditText saisiId;
    private EditText saisiMdp;
    private TextView texteErreur;
    private RequestQueue fileRequete;

    private ArrayList<String> informations;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        saisiId = findViewById(R.id.saisieId);
        saisiMdp = findViewById(R.id.saisiMdp);
        texteErreur = findViewById(R.id.texteErreur);
    }

    private RequestQueue getFileRequete() {
        if (fileRequete == null) {
            fileRequete = Volley.newRequestQueue(this);
        }
        // sinon
        return fileRequete;
    }

    public void clicConnexion(View view) {
        texteErreur.setText("");
        texteErreur.setVisibility(View.INVISIBLE);
        String login = saisiId.getText().toString();
        String mdp = saisiMdp.getText().toString();
        if (!login.isEmpty() && !mdp.isEmpty()) {
            JSONObject objetAEnvoyer = new JSONObject();
            boolean toutOk = true;
            try {
                objetAEnvoyer.put("login", login);
                objetAEnvoyer.put("mdp", mdp);
            } catch (JSONException e) {
                // l'exception ne doit pas se produire
                toutOk = false;
            }
            if (toutOk) {
                String url = URL;
                JsonObjectRequest requeteVolley = new JsonObjectRequest(Request.Method.POST, url, objetAEnvoyer,
                        // écouteur de la réponse renvoyée par la requête
                        new Response.Listener<JSONObject>() {
                            @Override
                            public void onResponse(JSONObject reponse) {
                                setZoneResultatAvecObjetJson(reponse);
                                Intent intention = new Intent(MainActivity.this, ConsultationActivity.class);
                                intention.putExtra("info", informations);
                                // lancement de l'activité secondaire via l'intention préalablement créée
                                startActivity(intention);
                                saisiId.setText("");
                                saisiMdp.setText("");
                            }
                        },
                        // écouteur du retour de la requête si aucun résultat n'est renvoyé
                        new Response.ErrorListener() {
                            @Override
                            public void onErrorResponse(VolleyError erreur) {
                                texteErreur.setVisibility(View.VISIBLE);
                                if (erreur == null || erreur.networkResponse == null) {
                                    texteErreur.setText(R.string.probleme_connexion);
                                } else {
                                    if (erreur.networkResponse.statusCode == 500) {
                                        texteErreur.setText(R.string.probleme_base);
                                    } else {
                                        texteErreur.setText(R.string.message_erreur_connexion);
                                    }
                                }
                            }
                        });
                getFileRequete().add(requeteVolley);
                // création d'une intention pour demander lancement de l'activité secondaire
            } else {
                texteErreur.setText(R.string.message_champ_vide);
            }
        } else {
            texteErreur.setVisibility(View.VISIBLE);
            texteErreur.setText(R.string.message_champ_vide);
        }
    }

    public void setZoneResultatAvecObjetJson(JSONObject reponse){
        try {
            informations = new ArrayList<>();
            informations.add(reponse.getString("id"));
            informations.add(reponse.getString("nom"));
            informations.add(reponse.getString("prenom"));
            informations.add(reponse.getString("identifiant"));
            informations.add(reponse.getString("num_tel"));
            informations.add(reponse.getString("mail"));
            informations.add(reponse.getString("cle"));
        } catch (JSONException e) {
            throw new RuntimeException(e);
        }
    }
}