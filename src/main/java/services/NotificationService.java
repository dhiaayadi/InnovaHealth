package services;

import entities.Notification;
import utils.MyDB;

import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class NotificationService {

    private MyDB dataSource;

    public NotificationService(MyDB dataSource) {
        this.dataSource = dataSource;
    }

    public void ajouter(Notification notification) {
        String sql = "INSERT INTO notification (message, date, is_read) VALUES (?, ?, ?)";

        try (Connection conn = dataSource.getConx();  // Connexion gérée par try-with-resources
             PreparedStatement stmt = conn.prepareStatement(sql)) {

            if (conn == null || conn.isClosed()) {
                System.err.println("La connexion est fermée !");
                return;
            }

            stmt.setString(1, notification.getMessage());
            stmt.setTimestamp(2, Timestamp.valueOf(notification.getDate()));
            stmt.setBoolean(3, notification.isRead());

            int rowsAffected = stmt.executeUpdate();
            if (rowsAffected > 0) {
                System.out.println("Notification ajoutée avec succès à la base de données.");
            } else {
                System.out.println("Aucune ligne ajoutée à la base de données.");
            }

        } catch (SQLException e) {
            System.err.println("Erreur lors de l'ajout de la notification : " + e.getMessage());
        }
    }

    public List<Notification> getUnreadNotifications() {
        List<Notification> notifications = new ArrayList<>();
        String sql = "SELECT * FROM notification WHERE is_read = FALSE";  // Changement ici

        try (Connection conn = dataSource.getConx();
             PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {

            while (rs.next()) {
                Notification notification = new Notification();
                notification.setMessage(rs.getString("message"));
                notification.setDate(rs.getTimestamp("date").toLocalDateTime());
                notification.setRead(rs.getBoolean("is_read"));  // Changement ici
                notifications.add(notification);
            }

        } catch (SQLException e) {
            System.err.println("Erreur lors de la récupération des notifications non lues : " + e.getMessage());
        }

        return notifications;
    }

    public void markAllAsRead() {
        String sql = "UPDATE notification SET is_read = TRUE WHERE is_read = FALSE";  // Changement ici

        try (Connection conn = dataSource.getConx();
             PreparedStatement stmt = conn.prepareStatement(sql)) {

            int rowsAffected = stmt.executeUpdate();
            System.out.println(rowsAffected + " notifications marquées comme lues.");
        } catch (SQLException e) {
            System.err.println("Erreur lors de la mise à jour des notifications : " + e.getMessage());
        }
    }

    public int getUnreadCount() {
        String sql = "SELECT COUNT(*) FROM notification WHERE is_read = FALSE";  // Changement ici
        int count = 0;

        try (Connection conn = dataSource.getConx();
             PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {

            if (rs.next()) {
                count = rs.getInt(1);
            }

        } catch (SQLException e) {
            System.err.println("Erreur lors du comptage des notifications non lues : " + e.getMessage());
        }

        return count;
    }

}
