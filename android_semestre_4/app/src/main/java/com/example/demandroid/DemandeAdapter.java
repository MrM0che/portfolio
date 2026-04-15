package com.example.demandroid;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.recyclerview.widget.RecyclerView;

import org.json.JSONObject;

import java.util.ArrayList;

public class DemandeAdapter extends RecyclerView.Adapter<DemandeViewHolder> {

    private ArrayList<JSONObject> liste;

    public DemandeAdapter(ArrayList<JSONObject> donnees) {
        liste = donnees;
    }


    @Override
    public DemandeViewHolder onCreateViewHolder(ViewGroup viewGroup, int itemType) {
        View view = LayoutInflater.from(
                viewGroup.getContext()).inflate(R.layout.carte,
                viewGroup,false);
        return new DemandeViewHolder(view);
    }

    @Override
    public void onBindViewHolder(DemandeViewHolder holder, int position) {
        JSONObject objet = liste.get(position);
        holder.bind(objet);
    }

    @Override
    public int getItemCount() {
        return liste.size();
    }
}
