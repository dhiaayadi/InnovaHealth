package service;

import entite.commande;
import util.DataSource;
import java.sql.*;
import java.time.LocalDateTime;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;

public class commandeService {
    private final ObservableList<commande> commandes = FXCollections.observableArrayList();

    public void createCommande(commande commande) {
        String query = "INSERT INTO commande (nom, prenom, montant_total, adresse_mail, remarques, " +
                "created_at, latitude, longitude, adresse_complete, qr_code_path) " +
                "VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        try (Connection connection = DataSource.getInstance().getConnection();
             PreparedStatement statement = connection.prepareStatement(query, Statement.RETURN_GENERATED_KEYS)) {

            statement.setString(1, commande.getNom());
            statement.setString(2, commande.getPrenom());
            statement.setDouble(3, commande.getMontantTotal());
            statement.setString(4, commande.getAdresseMail());
            statement.setString(5, commande.getRemarques());
            statement.setTimestamp(6, Timestamp.valueOf(commande.getCreatedAt()));
            statement.setDouble(7, commande.getLatitude());
            statement.setDouble(8, commande.getLongitude());
            statement.setString(9, commande.getAdresseComplete());
            statement.setString(10, commande.getQrCodePath());

            int affectedRows = statement.executeUpdate();

            if (affectedRows == 0) {
                throw new SQLException("La création de la commande a échoué, aucune ligne affectée.");
            }

            try (ResultSet generatedKeys = statement.getGeneratedKeys()) {
                if (generatedKeys.next()) {
                    commande.setId(generatedKeys.getInt(1));
                } else {
                    throw new SQLException("La création de la commande a échoué, aucun ID obtenu.");
                }
            }

            commandes.add(commande);
        } catch (SQLException e) {
            throw new RuntimeException("Erreur lors de la création de la commande: " + e.getMessage(), e);
        }
    }

    public ObservableList<commande> getAllCommandes() {
        String query = "SELECT * FROM commande";
        commandes.clear();

        try (Connection connection = DataSource.getInstance().getConnection();
             Statement statement = connection.createStatement();
             ResultSet resultSet = statement.executeQuery(query)) {

            while (resultSet.next()) {
                commande cmd = new commande();
                cmd.setId(resultSet.getInt("id"));
                cmd.setNom(resultSet.getString("nom"));
                cmd.setPrenom(resultSet.getString("prenom"));
                cmd.setMontantTotal(resultSet.getDouble("montant_total"));
                cmd.setAdresseMail(resultSet.getString("adresse_mail"));
                cmd.setRemarques(resultSet.getString("remarques"));
                cmd.setCreatedAt(resultSet.getTimestamp("created_at").toLocalDateTime());
                cmd.setLatitude(resultSet.getDouble("latitude"));
                cmd.setLongitude(resultSet.getDouble("longitude"));
                cmd.setAdresseComplete(resultSet.getString("adresse_complete"));
                cmd.setQrCodePath(resultSet.getString("qr_code_path"));

                commandes.add(cmd);
            }
        } catch (SQLException e) {
            throw new RuntimeException("Erreur lors de la récupération des commandes: " + e.getMessage(), e);
        }

        return commandes;
    }

    public commande getCommandeById(int id) {
        String query = "SELECT * FROM commande WHERE id = ?";

        try (Connection connection = DataSource.getInstance().getConnection();
             PreparedStatement statement = connection.prepareStatement(query)) {

            statement.setInt(1, id);
            try (ResultSet resultSet = statement.executeQuery()) {
                if (resultSet.next()) {
                    commande cmd = new commande();
                    cmd.setId(resultSet.getInt("id"));
                    cmd.setNom(resultSet.getString("nom"));
                    cmd.setPrenom(resultSet.getString("prenom"));
                    cmd.setMontantTotal(resultSet.getDouble("montant_total"));
                    cmd.setAdresseMail(resultSet.getString("adresse_mail"));
                    cmd.setRemarques(resultSet.getString("remarques"));
                    cmd.setCreatedAt(resultSet.getTimestamp("created_at").toLocalDateTime());
                    cmd.setLatitude(resultSet.getDouble("latitude"));
                    cmd.setLongitude(resultSet.getDouble("longitude"));
                    cmd.setAdresseComplete(resultSet.getString("adresse_complete"));
                    cmd.setQrCodePath(resultSet.getString("qr_code_path"));

                    return cmd;
                }
            }
        } catch (SQLException e) {
            throw new RuntimeException("Erreur lors de la récupération de la commande: " + e.getMessage(), e);
        }

        return null;
    }

    public void updateCommande(int id, commande updatedCommande) {
        String query = "UPDATE commande SET nom = ?, prenom = ?, montant_total = ?, " +
                "adresse_mail = ?, remarques = ?, created_at = ?, latitude = ?, " +
                "longitude = ?, adresse_complete = ?, qr_code_path = ? WHERE id = ?";

        try (Connection connection =DataSource.getInstance().getConnection();
             PreparedStatement statement = connection.prepareStatement(query)) {

            statement.setString(1, updatedCommande.getNom());
            statement.setString(2, updatedCommande.getPrenom());
            statement.setDouble(3, updatedCommande.getMontantTotal());
            statement.setString(4, updatedCommande.getAdresseMail());
            statement.setString(5, updatedCommande.getRemarques());
            statement.setTimestamp(6, Timestamp.valueOf(updatedCommande.getCreatedAt()));
            statement.setDouble(7, updatedCommande.getLatitude());
            statement.setDouble(8, updatedCommande.getLongitude());
            statement.setString(9, updatedCommande.getAdresseComplete());
            statement.setString(10, updatedCommande.getQrCodePath());
            statement.setInt(11, id);

            statement.executeUpdate();
        } catch (SQLException e) {
            throw new RuntimeException("Erreur lors de la mise à jour de la commande: " + e.getMessage(), e);
        }
    }

    public void deleteCommande(int id) {
        String query = "DELETE FROM commande WHERE id = ?";

        try (Connection connection = DataSource.getInstance().getConnection();
             PreparedStatement statement = connection.prepareStatement(query)) {

            statement.setInt(1, id);
            statement.executeUpdate();
        } catch (SQLException e) {
            throw new RuntimeException("Erreur lors de la suppression de la commande: " + e.getMessage(), e);
        }
    }
}