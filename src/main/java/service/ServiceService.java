package service;

import entite.Service;
import util.DataSource;

import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class ServiceService implements IService<Service> {

    private final Connection cnx;
    private PreparedStatement pst;
    private Statement ste;
    private ResultSet rs;

    public ServiceService() {
        cnx = DataSource.getInstance().getConnection();
    }

    @Override
    public void create(Service service) {
        String requete = "INSERT INTO services (nom, content, created, updated, categorie, dispo_domicile, duree, prix, image, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        try {
            pst = cnx.prepareStatement(requete);
            pst.setString(1, service.getNom());
            pst.setString(2, service.getContent());
            pst.setDate(3, service.getCreated());
            pst.setDate(4, service.getUpdated());
            pst.setString(5, service.getCategorie());
            pst.setBoolean(6, service.isDispoDomicile());
            pst.setInt(7, service.getDuree());
            pst.setInt(8, service.getPrix());
            pst.setString(9, service.getImage());
            pst.setFloat(10, service.getRating());
            pst.executeUpdate();
            System.out.println("✅ Service ajouté avec succès !");
        } catch (SQLException e) {
            System.err.println("Erreur lors de l'ajout du service : " + e.getMessage());
        }
    }

    @Override
    public List<Service> readAll() {
        List<Service> list = new ArrayList<>();
        String requete = "SELECT * FROM services";
        try {
            ste = cnx.createStatement();
            rs = ste.executeQuery(requete);
            while (rs.next()) {
                list.add(new Service(
                        rs.getInt("id"),
                        rs.getString("nom"),
                        rs.getString("content"),
                        rs.getDate("created"),
                        rs.getDate("updated"),
                        rs.getString("categorie"),
                        rs.getBoolean("dispo_domicile"),
                        rs.getInt("duree"),
                        rs.getInt("prix"),
                        rs.getString("image"),
                        rs.getFloat("rating")
                ));
            }
        } catch (SQLException e) {
            System.err.println("Erreur lors de la récupération des services : " + e.getMessage());
        }
        return list;
    }

    @Override
    public Service readById(int id) {
        String requete = "SELECT * FROM services WHERE id=?";
        try {
            pst = cnx.prepareStatement(requete);
            pst.setInt(1, id);
            rs = pst.executeQuery();
            if (rs.next()) {
                return new Service(
                        rs.getInt("id"),
                        rs.getString("nom"),
                        rs.getString("content"),
                        rs.getDate("created"),
                        rs.getDate("updated"),
                        rs.getString("categorie"),
                        rs.getBoolean("dispo_domicile"),
                        rs.getInt("duree"),
                        rs.getInt("prix"),
                        rs.getString("image"),
                        rs.getFloat("rating")
                );
            }
        } catch (SQLException e) {
            System.err.println("Erreur lors de la lecture par ID : " + e.getMessage());
        }
        return null;
    }

    @Override
    public void update(Service service) {
        String requete = "UPDATE services SET nom=?, content=?, created=?, updated=?, categorie=?, dispo_domicile=?, duree=?, prix=?, image=?, rating=? WHERE id=?";
        try {
            pst = cnx.prepareStatement(requete);
            pst.setString(1, service.getNom());
            pst.setString(2, service.getContent());
            pst.setDate(3, service.getCreated());
            pst.setDate(4, service.getUpdated());
            pst.setString(5, service.getCategorie());
            pst.setBoolean(6, service.isDispoDomicile());
            pst.setInt(7, service.getDuree());
            pst.setInt(8, service.getPrix());
            pst.setString(9, service.getImage());
            pst.setFloat(10, service.getRating());
            pst.setInt(11, service.getId());
            pst.executeUpdate();
            System.out.println("✅ Service mis à jour !");
        } catch (SQLException e) {
            System.err.println("Erreur lors de la mise à jour : " + e.getMessage());
        }
    }

    @Override
    public void delete(Service service) {
        String requete = "DELETE FROM services WHERE id=?";
        try {
            pst = cnx.prepareStatement(requete);
            pst.setInt(1, service.getId());
            pst.executeUpdate();
            System.out.println("🗑️ Service supprimé !");
        } catch (SQLException e) {
            System.err.println("Erreur lors de la suppression : " + e.getMessage());
        }
    }

    // Alias pratique
    public Service findById(int id) {
        return readById(id);
    }

    // ✅ Méthode attendue dans CardController.java
    public void updateRating(int id, float newRating) {
        try {
            String sql = "UPDATE services SET rating = ? WHERE id = ?";
            pst = cnx.prepareStatement(sql);
            pst.setFloat(1, newRating);
            pst.setInt(2, id);
            pst.executeUpdate();
        } catch (SQLException e) {
            System.err.println("Erreur updateRating : " + e.getMessage());
        }
    }
}
