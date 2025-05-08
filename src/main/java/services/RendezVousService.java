package services;

import entities.RendezVous;
import utils.MyDB;


import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class RendezVousService {
    private Connection conn;

    public RendezVousService() {
        conn = MyDB.getInstance().getConx();
    }
    
    private void validateConnection() throws SQLException {
        if (conn == null || conn.isClosed()) {
            System.out.println("Reconnecting to database...");
            conn = MyDB.getInstance().getConx();
        }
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
            pst.setInt(1, rv.getId());
            return pst.executeUpdate() > 0;
        } catch (SQLException e) {
            System.err.println("Erreur suppression: " + e.getMessage());
            return false;
        }
    }

    public boolean add(RendezVous rv) {
        String query = "INSERT INTO rendez_vous (services_id, nom_client, title, lieu, adresse, start, end, telephone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        try (PreparedStatement pst = conn.prepareStatement(query)) {
            pst.setInt(1, rv.getServicesId());
            pst.setString(2, rv.getNomClient());
            pst.setString(3, rv.getTitle());
            pst.setString(4, rv.getLieu());
            pst.setString(5, rv.getAdresse());
            pst.setTimestamp(6, rv.getStart());
            pst.setTimestamp(7, rv.getEnd());
            pst.setString(8, rv.getTelephone());
            return pst.executeUpdate() > 0;
        } catch (SQLException e) {
            System.err.println("Erreur insertion: " + e.getMessage());
            return false;
        }
    }
    public boolean update(RendezVous rv) {
        try {
            validateConnection();
            
            if (rv == null) {
                System.err.println("Error: RendezVous object is null");
                return false;
            }

            String query = "UPDATE rendez_vous SET services_id=?, nom_client=?, title=?, lieu=?, adresse=?, start=?, end=?, telephone=? WHERE id=?";
            
            // Debug log the values being set
            System.out.println("\n=== Update RendezVous Operation ===");
            System.out.println("Updating RendezVous with ID: " + rv.getId());
            System.out.println("services_id: " + rv.getServicesId());
            System.out.println("nom_client: " + rv.getNomClient());
            System.out.println("title: " + rv.getTitle());
            System.out.println("lieu: " + rv.getLieu());
            System.out.println("adresse: " + rv.getAdresse());
            System.out.println("start: " + rv.getStart());
            System.out.println("end: " + rv.getEnd());
            System.out.println("telephone: " + rv.getTelephone());
            System.out.println("=================================\n");

            try (PreparedStatement pst = conn.prepareStatement(query)) {
                pst.setInt(1, rv.getServicesId());
                pst.setString(2, rv.getNomClient());
                pst.setString(3, rv.getTitle());
                pst.setString(4, rv.getLieu());
                pst.setString(5, rv.getAdresse());
                pst.setTimestamp(6, rv.getStart());
                pst.setTimestamp(7, rv.getEnd());
                pst.setString(8, rv.getTelephone());
                pst.setInt(9, rv.getId());

                System.out.println("Executing SQL update...");
                int result = pst.executeUpdate();
                System.out.println("Update result: " + result + " rows affected");
                
                if (result == 0) {
                    System.err.println("Warning: No rows were updated. Record might not exist.");
                }
                
                return result > 0;
            }
        } catch (SQLException e) {
            System.err.println("\n=== SQL Error Details ===");
            System.err.println("Error during update: " + e.getMessage());
            System.err.println("SQL State: " + e.getSQLState());
            System.err.println("Error Code: " + e.getErrorCode());
            e.printStackTrace();
            System.err.println("=======================\n");
            return false;
        } catch (Exception e) {
            System.err.println("\n=== Unexpected Error ===");
            System.err.println("Error during update: " + e.getMessage());
            e.printStackTrace();
            System.err.println("=======================\n");
            return false;
        } finally {
            try {
                if (conn != null && !conn.getAutoCommit()) {
                    conn.setAutoCommit(true);
                }
            } catch (SQLException e) {
                System.err.println("Error resetting auto-commit: " + e.getMessage());
            }
        }
    }
    
    public void verifyTableStructure() {
        try {
            validateConnection();
            
            DatabaseMetaData metaData = conn.getMetaData();
            ResultSet columns = metaData.getColumns(null, null, "rendez_vous", null);
            
            System.out.println("\n=== Table Structure ===");
            while (columns.next()) {
                String columnName = columns.getString("COLUMN_NAME");
                String columnType = columns.getString("TYPE_NAME");
                int columnSize = columns.getInt("COLUMN_SIZE");
                String nullable = columns.getInt("NULLABLE") == DatabaseMetaData.columnNullable ? "YES" : "NO";
                
                System.out.println("Column: " + columnName);
                System.out.println("  Type: " + columnType);
                System.out.println("  Size: " + columnSize);
                System.out.println("  Nullable: " + nullable);
                System.out.println("-------------------");
            }
            System.out.println("=====================\n");
            
        } catch (SQLException e) {
            System.err.println("Error getting table structure: " + e.getMessage());
            e.printStackTrace();
        }
    }

    public void testConnection() {
        try {
            validateConnection();
            System.out.println("\n=== Database Connection Test ===");
            System.out.println("Connection valid: " + !conn.isClosed());
            System.out.println("Auto-commit enabled: " + conn.getAutoCommit());
            System.out.println("Transaction isolation level: " + conn.getTransactionIsolation());
            System.out.println("============================\n");
        } catch (SQLException e) {
            System.err.println("Connection test failed: " + e.getMessage());
            e.printStackTrace();
        }
    }

}