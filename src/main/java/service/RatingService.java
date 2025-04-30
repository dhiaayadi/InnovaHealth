package service;

import entite.Rating;
import util.DataSource;
import java.sql.*;

public class RatingService {

    private final Connection cnx = DataSource.getInstance().getConnection();
    private PreparedStatement pst;
    private ResultSet rs;

    public void addRating(Rating rating) {
        String sql = "INSERT INTO ratings (service_id, note) VALUES (?, ?)";
        try {
            pst = cnx.prepareStatement(sql);
            pst.setInt(1, rating.getServiceId());
            pst.setInt(2, rating.getNote());
            pst.executeUpdate();
            System.out.println("✅ Note ajoutée !");
        } catch (SQLException e) {
            System.out.println("❌ Erreur ajout rating: " + e.getMessage());
        }
    }

    public float calculateAverageRating(int serviceId) {
        String sql = "SELECT AVG(note) as avg_note FROM ratings WHERE service_id = ?";
        try {
            pst = cnx.prepareStatement(sql);
            pst.setInt(1, serviceId);
            rs = pst.executeQuery();
            if (rs.next()) {
                return rs.getFloat("avg_note");
            }
        } catch (SQLException e) {
            System.out.println("❌ Erreur moyenne rating: " + e.getMessage());
        }
        return 0;
    }
}
