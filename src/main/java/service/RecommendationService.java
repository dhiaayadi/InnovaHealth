package service;

import entite.Offre;
import org.apache.mahout.cf.taste.impl.model.file.FileDataModel;
import org.apache.mahout.cf.taste.impl.recommender.svd.SVDRecommender;
import org.apache.mahout.cf.taste.model.DataModel;
import org.apache.mahout.cf.taste.recommender.RecommendedItem;

import java.io.*;
import java.util.*;
import java.util.stream.Collectors;

public class RecommendationService {
    private static final String INTERACTION_FILE = "user_interactions.csv";
    private static final String MODEL_FILE = "recommendation_model.dat";
    private SVDRecommender recommender;
    private final OffreService offreService = new OffreService();

    public RecommendationService() {
        loadModel();
    }

    private void loadModel() {
        try {
            File modelFile = new File(MODEL_FILE);
            if (modelFile.exists()) {
                try (ObjectInputStream in = new ObjectInputStream(new FileInputStream(MODEL_FILE))) {
                    recommender = (SVDRecommender) in.readObject();
                }
            } else {
                // Fallback : initialiser un modèle vide avec les données disponibles
                File dataFile = new File(INTERACTION_FILE);
                if (dataFile.exists()) {
                    DataModel model = new FileDataModel(dataFile);
                    recommender = new SVDRecommender(model, new org.apache.mahout.cf.taste.impl.recommender.svd.ALSWRFactorizer(model, 10, 0.05, 10));
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    public String checkHealth() {
        return "Service healthy";
    }

    public void logInteraction(int userId, int offerId, String actionType) {
        try (BufferedWriter writer = new BufferedWriter(new FileWriter(INTERACTION_FILE, true))) {
            // Attribuer une note de 1 pour l'action "add_to_cart"
            writer.write(userId + "," + offerId + ",1," + System.currentTimeMillis() + "\n");
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    public List<Offre> getRecommendations(int userId, int limit) {
        List<Offre> allOffers = offreService.readAllWithSponsor();
        if (recommender == null || allOffers == null || allOffers.isEmpty()) {
            // Fallback : trier par prix remisé si le modèle n'est pas disponible
            return allOffers.stream()
                    .sorted(Comparator.comparingDouble(this::getDiscountedPrice))
                    .limit(limit)
                    .collect(Collectors.toList());
        }

        try {
            List<RecommendedItem> recommendedItems = recommender.recommend(userId, limit);
            List<Integer> recommendedOfferIds = recommendedItems.stream()
                    .map(item -> (int) item.getItemID())
                    .collect(Collectors.toList());

            // Retourner les offres recommandées, triées par score, suivies des autres offres triées par prix
            List<Offre> recommendedOffers = allOffers.stream()
                    .filter(offre -> recommendedOfferIds.contains(offre.getId()))
                    .sorted(Comparator.comparingInt(offre -> recommendedOfferIds.indexOf(offre.getId())))
                    .collect(Collectors.toList());

            // Ajouter d'autres offres si moins de 'limit' recommandations
            List<Offre> otherOffers = allOffers.stream()
                    .filter(offre -> !recommendedOfferIds.contains(offre.getId()))
                    .sorted(Comparator.comparingDouble(this::getDiscountedPrice))
                    .limit(limit - recommendedOffers.size())
                    .collect(Collectors.toList());

            recommendedOffers.addAll(otherOffers);
            return recommendedOffers;
        } catch (Exception e) {
            e.printStackTrace();
            // Fallback en cas d'erreur
            return allOffers.stream()
                    .sorted(Comparator.comparingDouble(this::getDiscountedPrice))
                    .limit(limit)
                    .collect(Collectors.toList());
        }
    }

    private double getDiscountedPrice(Offre offre) {
        if (offre.getPrix() >= 0 && offre.getRemise() >= 0) {
            return offre.getPrix() * (1 - offre.getRemise() / 100.0);
        }
        return offre.getPrix() >= 0 ? offre.getPrix() : Double.MAX_VALUE;
    }
}