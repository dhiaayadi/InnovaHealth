package service;

import entite.commande;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;

public class commandeService {
    private final ObservableList<commande> commandes = FXCollections.observableArrayList();
    private int nextId = 1;

    // Add a new commande
    public void createCommande(commande commande) {
        commande.setId(nextId++);
        commandes.add(commande);
    }

    // Get all commandes
    public ObservableList<commande> getAllCommandes() {
        return commandes;
    }

    // Get a commande by ID
    public commande getCommandeById(int id) {
        return commandes.stream()
                .filter(commande -> commande.getId() == id)
                .findFirst()
                .orElse(null);
    }

    // Update a commande
    public void updateCommande(int id, commande updatedCommande) {
        commande existingCommande = getCommandeById(id);
        if (existingCommande != null) {
            existingCommande.setNom(updatedCommande.getNom());
            existingCommande.setPrenom(updatedCommande.getPrenom());
            existingCommande.setMontantTotal(updatedCommande.getMontantTotal());
            existingCommande.setAdresseMail(updatedCommande.getAdresseMail());
            existingCommande.setRemarques(updatedCommande.getRemarques());
            existingCommande.setCreatedAt(updatedCommande.getCreatedAt());
            existingCommande.setLatitude(updatedCommande.getLatitude());
            existingCommande.setLongitude(updatedCommande.getLongitude());
            existingCommande.setAdresseComplete(updatedCommande.getAdresseComplete());
            existingCommande.setQrCodePath(updatedCommande.getQrCodePath());
        } else {
            throw new RuntimeException("Commande not found with id " + id);
        }
    }

    // Delete a commande
    public void deleteCommande(int id) {
        commande commande = getCommandeById(id);
        if (commande != null) {
            commandes.remove(commande);
        }
    }
}