package application.model.jeuUtils;

import application.model.pictogramme.Pictogramme;

import java.util.ArrayList;
import java.util.Collections;

public class Question {
    private Pictogramme reponse;
    private ArrayList<Pictogramme> propositions;


    public Question(Pictogramme reponse, ArrayList<Pictogramme> propositions) {
        this.reponse = reponse;
        this.propositions = propositions;
        this.propositions.add(reponse);
        Collections.shuffle(propositions);
    }

    public Pictogramme getReponse() {return this.reponse;}
    public ArrayList<Pictogramme> getPropositions() {return this.propositions;}
}
