package service;

import entite.Offre;
import java.util.List;
import java.util.Comparator;
import java.util.stream.Collectors;

public class RecommendationService {

    public String checkHealth() {
        return "Service healthy";
    }

    public List<Offre> getRecommendations(int userId, int limit) {
        // Implémentation temporaire - sera remplacée
        OffreService offreService = new OffreService();
        List<Offre> allOffers = offreService.readAllWithSponsor();

        // Trier les offres par prix remisé (du moins cher au plus cher)
        List<Offre> sortedOffers = allOffers.stream()
                .sorted(Comparator.comparingDouble(this::getDiscountedPrice))
                .limit(limit)
                .collect(Collectors.toList());

        return sortedOffers;
    }

    private double getDiscountedPrice(Offre offre) {
        if (offre.getPrix() >= 0 && offre.getRemise() >= 0) {
            return offre.getPrix() * (1 - offre.getRemise() / 100.0);
        }
        return offre.getPrix();
    }

    public void logInteraction(int userId, int offerId, String actionType) {
        // À implémenter pour suivre les interactions
        System.out.printf("Interaction logged: User %d, Offer %d, Action %s%n",
                userId, offerId, actionType);
    }
}