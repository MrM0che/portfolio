package com.example.demandroid;

import android.view.View;
import android.widget.Button;
import android.widget.ImageButton;
import android.widget.TextView;

import androidx.recyclerview.widget.RecyclerView;

import org.json.JSONException;
import org.json.JSONObject;

import java.util.ArrayList;
import java.util.Arrays;

public class DemandeViewHolder extends RecyclerView.ViewHolder {

    private ImageButton boutonDemande;
    private TextView typeDemande;
    private TextView champDemande;
    private TextView texteDemande;

    public DemandeViewHolder(View itemView) {
        super(itemView);
        boutonDemande = itemView.findViewById(R.id.boutonDemande);
        typeDemande = itemView.findViewById(R.id.typeDemande);
        champDemande = itemView.findViewById(R.id.champDemande);
        texteDemande = itemView.findViewById(R.id.texteDemande);
    }

    public void bind(JSONObject objet){
        try {
            boutonDemande.setId(Integer.parseInt(objet.getString("idDemande")));
            typeDemande.setText(objet.getString("type"));
            if (objet.getString("nom").equals("null")) {
                champDemande.setText("");
            } else {
                champDemande.setText(objet.getString("nom"));
            }
            String texte;
            if (objet.getString("texte").length() > 100) {
                texte = objet.getString("texte").substring(0,100) + "...";
            } else {
                texte = objet.getString("texte");
            }
            texteDemande.setText(texte);
        } catch (JSONException e) {
            throw new RuntimeException(e);
        }
    }

}
