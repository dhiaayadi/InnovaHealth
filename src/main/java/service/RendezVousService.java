package service;

import entite.RendezVous;
import util.DataSource;

import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class RendezVousService {
    private Connection conn;

    public RendezVousService() {
        conn = DataSource.getInstance().getConnection();
    }

    public List<RendezVous> readAll() {
        List<RendezVous> list = new ArrayList<>();
        String query = "SELECT * FROM rendez_vous";

        try (Statement st = conn.createStatement();
             ResultSet rs = st.executeQuery(query)) {

            while (rs.next()) {
                list.add(new RendezVous(
                        rs.getInt("id"),
                        rs.getInt("services_id"),
                        rs.getString("nom_client"),
                        rs.getString("title"),
                        rs.getString("lieu"),
                        rs.getString("adresse"),
                        rs.getTimestamp("start"),
                        rs.getTimestamp("end"),
                        rs.getString("telephone")
                ));
            }
        } catch (SQLException e) {
            System.err.println("Erreur lors de la lecture: " + e.getMessage());
        }
        return list;
    }

    public boolean delete(RendezVous rv) {
        String query = "DELETE FROM rendez_vous WHERE id = ?";
        try (PreparedStatement pst = conn.prepareStatement(query)) {
            pst.setInt(1, rv.getId());  // Utilisez rv.getId() au lieu de rv
            return pst.executeUpdate() > 0;
        } catch (SQLException e) {
            System.err.println("Erreur suppression: " + e.getMessage());
            return false;
        }
    }
}