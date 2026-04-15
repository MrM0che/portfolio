package com.example.demandroid;

import android.app.AlertDialog;
import android.content.ClipData;
import android.content.DialogInterface;
import android.content.Intent;
import android.media.RouteListingPreference;
import android.os.Bundle;
import android.view.View;
import android.widget.AdapterView;
import android.widget.ArrayAdapter;
import android.widget.EditText;
import android.widget.Spinner;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.android.volley.AuthFailureError;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.JsonArrayRequest;
import com.android.volley.toolbox.JsonObjectRequest;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.io.UnsupportedEncodingException;
import java.net.URLEncoder;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.Map;

public class SignalementActivity extends AppCompatActivity implements AdapterView.OnItemSelectedListener {
    public static final String URL_INSERTION = "http://10.0.2.2/SAE_API/src/api/insertion/%s";
    public static final String URL_ANNEXE = "http://10.0.2.2/SAE_API/src/api/annexe/%s";
    private TextView texteHeader;
    private TextView texteChamp;
    private Spinner spinSignalement;
    private Spinner spinChamp;
    private EditText message;
    private RequestQueue fileRequete;
    private ArrayList<String> info;
    private String[] typesSignalement;
    private String[] cleSignalement;
    private String[] champSignalement;
    private String[] cleChamp;
    private String type;
    private String champ;
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_signalement);
        texteHeader = findViewById(R.id.texteHeader);
        texteChamp = findViewById(R.id.texteChamp);
        message = findViewById(R.id.message);
        info = getIntent().getStringArrayListExtra("info");
        texteHeader.setText(info.get(3));



        try {
            String idUser = URLEncoder.encode(info.get(0),"UTF-8");
            if (!idUser.isEmpty()) {
                String url = String.format(URL_ANNEXE, idUser);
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
                        }){
                    @Override
                    public Map getHeaders() throws AuthFailureError {
                        HashMap<String, String> headers = new HashMap<>();
                        headers.put("APIKEYDEMONAPPLI", info.get(6));
                        return headers;
                    }
                };
                getFileRequete().add(requeteVolley);
                // création d'une intention pour demander lancement de l'activité secondaire

            } else {
                alerte(getResources().getString(R.string.message_champ_vide));
            }
        } catch (UnsupportedEncodingException e) {
            Toast.makeText(this,R.string.message_erreur_url,Toast.LENGTH_LONG).show();
        }




    }

    private void setZoneResultatAvecArrayJson(JSONArray reponse) {
        try {
            JSONArray array = reponse.getJSONArray(0);
            typesSignalement = new String[array.length()];
            cleSignalement = new String[array.length()];
            for (int i = 0; i < array.length(); i++) {
                JSONObject objet = array.getJSONObject(i);
                typesSignalement[i] = objet.getString("type");
                cleSignalement[i] = objet.getString("idType");
            }
            array = reponse.getJSONArray(1);
            champSignalement = new String[array.length()];
            cleChamp = new String[array.length()];
            for (int i = 0; i < array.length(); i++) {
                JSONObject objet = array.getJSONObject(i);
                champSignalement[i] = objet.getString("nom");
                cleChamp[i] = objet.getString("idChampS");
            }
            spinSignalement = findViewById(R.id.spinSignalement);
            spinChamp = findViewById(R.id.spinChamp);

            ArrayAdapter<String> adapteurSignalement = new ArrayAdapter<>(this,android.R.layout.simple_spinner_item,typesSignalement);
            ArrayAdapter<String> adapteurChamp = new ArrayAdapter<>(this,android.R.layout.simple_spinner_item,champSignalement);

            adapteurSignalement.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
            adapteurChamp.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);

            spinSignalement.setAdapter(adapteurSignalement);
            spinChamp.setAdapter(adapteurChamp);

            spinSignalement.setOnItemSelectedListener(this);
            spinChamp.setOnItemSelectedListener(this);

            type = typesSignalement[0];
            champ = champSignalement[0];
        } catch (JSONException e) {
            throw new RuntimeException(e);
        }
    }

    private RequestQueue getFileRequete() {
        if (fileRequete == null) {
            fileRequete = Volley.newRequestQueue(this);
        }
        // sinon
        return fileRequete;
    }

    public void deconnexion(View view) {
        finish();
    }

    public void clicValidation(View view) {
        try {
            String id = URLEncoder.encode(info.get(0),"UTF-8");
            String texte = message.getText().toString();
            if (!texte.equals("")) {
                JSONObject objetAEnvoyer = new JSONObject();
                boolean toutOk = true;
                try {
                    objetAEnvoyer.put("type", type);
                    objetAEnvoyer.put("texte", texte);
                    objetAEnvoyer.put("champ", champ);
                } catch (JSONException e) {
                    // l'exception ne doit pas se produire
                    toutOk = false;
                }
                if (toutOk) {
                    String url = String.format(URL_INSERTION, id);
                    JsonObjectRequest requeteVolley = new JsonObjectRequest(Request.Method.POST, url, objetAEnvoyer,
                            // écouteur de la réponse renvoyée par la requête
                            new Response.Listener<JSONObject>() {
                                @Override
                                public void onResponse(JSONObject reponse) {
                                    Intent intention = new Intent(SignalementActivity.this, ConsultationActivity.class);
                                    intention.putExtra("info", info);
                                    // lancement de l'activité secondaire via l'intention préalablement créée
                                    startActivity(intention);
                                    finish();
                                }
                            },
                            // écouteur du retour de la requête si aucun résultat n'est renvoyé
                            new Response.ErrorListener() {
                                @Override
                                public void onErrorResponse(VolleyError erreur) {
                                    if (erreur == null || erreur.networkResponse == null) {
                                        alerteRetour(getResources().getString(R.string.probleme_connexion));
                                    } else {
                                        alerte(getResources().getString(R.string.message_erreur_insertion));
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
                }
            } else {
                alerte(getResources().getString(R.string.message_champ_vide));
            }
        } catch (UnsupportedEncodingException e) {
            Toast.makeText(this,R.string.message_erreur_url,Toast.LENGTH_LONG).show();
        }
    }


    public void retour(View view) {
        Intent intention = new Intent(SignalementActivity.this, ConsultationActivity.class);
        intention.putExtra("info", info);
        // lancement de l'activité secondaire via l'intention préalablement créée
        startActivity(intention);
        finish();
    }

    public void alerte(String message) {
        new AlertDialog.Builder(this)
                .setTitle(R.string.titre_erreur)
                .setMessage(message)
                .setNeutralButton(R.string.ok, null)
                .show();
    }

    public void alerteRetour(String message) {
        new AlertDialog.Builder(this)
                .setTitle(R.string.titre_erreur)
                .setMessage(message)
                .setNeutralButton(R.string.ok, new DialogInterface.OnClickListener() {
                    @Override
                    public void onClick(DialogInterface dialogInterface, int i) {
                        Intent intention = new Intent(SignalementActivity.this, ConsultationActivity.class);
                        intention.putExtra("info", info);
                        // lancement de l'activité secondaire via l'intention préalablement créée
                        startActivity(intention);
                        finish();
                    }
                })
                .show();
    }

    @Override
    public void onItemSelected(AdapterView<?> adapterView, View view, int i, long l) {
        if (adapterView.getId() == R.id.spinSignalement) {
            type = cleSignalement[i];
            if (i == 0 || i == 1 || i == 2) {
                champ = cleChamp[0];
                spinChamp.setSelection(0);
                texteChamp.setVisibility(View.VISIBLE);
                spinChamp.setVisibility(View.VISIBLE);
            } else {
                champ = null;
                texteChamp.setVisibility(View.INVISIBLE);
                spinChamp.setVisibility(View.INVISIBLE);
            }
        } else {
            champ = cleChamp[i];
        }
    }

    @Override
    public void onNothingSelected(AdapterView<?> adapterView) {
        //nothing
    }
}
