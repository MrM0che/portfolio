package com.example.demandroid;

import android.app.AlertDialog;
import android.content.DialogInterface;
import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.Button;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.android.volley.AuthFailureError;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.io.UnsupportedEncodingException;
import java.net.URLEncoder;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.Map;

public class GestionDemandes extends AppCompatActivity {
    public static final String URL = "http://10.0.2.2/SAE_API/src/api/recuperation/%s";
    private TextView texteHeader;
    private RecyclerView listeDemande;
    private ArrayList<String> info;
    private RequestQueue fileRequete;
    private ArrayList<JSONObject> listeObjet;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_demandes);

        texteHeader = findViewById(R.id.texteHeader);
        info = getIntent().getStringArrayListExtra("info");
        texteHeader.setText(info.get(3));
        listeDemande = findViewById(R.id.listeDemande);

        LinearLayoutManager gestionnaireLineaire = new LinearLayoutManager(this);
        listeDemande.setLayoutManager(gestionnaireLineaire);

        try {
            String id = URLEncoder.encode(info.get(0),"UTF-8");
            String url = String.format(URL, id);
            JsonArrayRequest requeteVolley = new JsonArrayRequest(Request.Method.GET, url, null,
                    // écouteur de la réponse renvoyée par la requête
                    new Response.Listener<JSONArray>() {
                        @Override
                        public void onResponse(JSONArray reponse) {
                            setZoneResultatAvecArrayJson(reponse);
                        }
                    },
                    // écouteur du retour de la requête si aucun résultat n'est renvoyé
                    new Response.ErrorListener() {
                        @Override
                        public void onErrorResponse(VolleyError erreur) {
                            if (erreur == null || erreur.networkResponse == null) {
                                alerteRetour(getResources().getString(R.string.probleme_connexion));
                            } else {
                                alerteRetour(getResources().getString(R.string.probleme_base));
                            }
                        }
                    }) {
                @Override
                public Map getHeaders() throws AuthFailureError {
                    HashMap<String, String> headers = new HashMap<>();
                    headers.put("APIKEYDEMONAPPLI", info.get(6));
                    return headers;
                }
            };
            getFileRequete().add(requeteVolley);
        } catch (UnsupportedEncodingException e) {
            Toast.makeText(this,R.string.message_erreur_url,Toast.LENGTH_LONG).show();
        }
    }

    private RequestQueue getFileRequete() {
        if (fileRequete == null) {
            fileRequete = Volley.newRequestQueue(this);
        }
        // sinon
        return fileRequete;
    }

    public void setZoneResultatAvecArrayJson(JSONArray reponse){
        listeObjet = new ArrayList<>();
        try {
            for (int i = 0; i < reponse.length(); i++) {
                listeObjet.add(reponse.getJSONObject(i));
            }
            DemandeAdapter adapteur = new DemandeAdapter(listeObjet);

            listeDemande.setAdapter(adapteur);

        } catch (JSONException e) {
            throw new RuntimeException(e);
        }
    }

    public void deconnexion(View view) {
        finish();
    }

    public void retour(View view) {
        Intent intention = new Intent(GestionDemandes.this, ConsultationActivity.class);
        intention.putExtra("info",info);
        // lancement de l'activité secondaire via l'intention préalablement créée
        startActivity(intention);
        finish();
    }

    public void modifier(View view) {
        Intent intention = new Intent(GestionDemandes.this, ModificationActivity.class);
        intention.putExtra("info",info);
        intention.putExtra("idDemande",view.getId());
        startActivity(intention);
        finish();
    }

    public void alerteRetour(String message) {
        new AlertDialog.Builder(this)
                .setTitle(R.string.titre_erreur)
                .setMessage(message)
                .setNeutralButton(R.string.ok, new DialogInterface.OnClickListener() {
                    @Override
                    public void onClick(DialogInterface dialogInterface, int i) {
                        Intent intention = new Intent(GestionDemandes.this, ConsultationActivity.class);
                        intention.putExtra("info", info);
                        // lancement de l'activité secondaire via l'intention préalablement créée
                        startActivity(intention);
                        finish();
                    }
                })
                .show();
    }
}
