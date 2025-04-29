package service;

import org.apache.mahout.cf.taste.impl.model.file.FileDataModel;
import org.apache.mahout.cf.taste.impl.recommender.svd.ALSWRFactorizer;
import org.apache.mahout.cf.taste.impl.recommender.svd.SVDRecommender;
import org.apache.mahout.cf.taste.model.DataModel;

import java.io.*;

public class RecommendationModelTrainer {
    private static final String INTERACTION_FILE = "user_interactions.csv";

    public static void trainModel() {
        try {
            File dataFile = new File(INTERACTION_FILE);
            if (!dataFile.exists()) {
                System.out.println("Aucune donnée d'interaction disponible.");
                return;
            }

            DataModel model = new FileDataModel(dataFile);
            ALSWRFactorizer factorizer = new ALSWRFactorizer(model, 10, 0.05, 10); // 10 facteurs latents
            SVDRecommender recommender = new SVDRecommender(model, factorizer);

            System.out.println("Modèle entraîné avec succès (non sauvegardé).");
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    public static void main(String[] args) {
        trainModel();
    }
}