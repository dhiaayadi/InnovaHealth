package service;

import entite.PasswordHasher;
import entite.Utilisateur;
import org.mindrot.jbcrypt.BCrypt;
import util.DataSource;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.time.LocalDateTime;
import java.time.temporal.ChronoUnit;
import java.util.UUID;

public class UtilisateurService implements IUtilisateurService {
    private final DataSource dataSource = DataSource.getInstance();
    // Méthode pour insérer un nouvel utilisateur avec un mot de passe haché
    public boolean insererUtilisateur(String email, String password, String nom, String prenom, int age, String type, String numeroTelephone) {
        // Vérifier si l'email existe déjà
        if (emailExiste(email)) {
            System.err.println("L'email " + email + " existe déjà.");
            return false;
        }

        // Hacher le mot de passe avec jBCrypt
        String hashedPassword = PasswordHasher.hash(password);
        if (hashedPassword == null) {
            System.err.println("Erreur lors du hachage du mot de passe.");
            return false;
        }

        // Requête SQL pour insérer l'utilisateur
        String query = "INSERT INTO utilisateur (email, password, nom, prenom, age, type, numeroTelephone) VALUES (?, ?, ?, ?, ?, ?, ?)";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            stmt.setString(2, hashedPassword);
            stmt.setString(3, nom);
            stmt.setString(4, prenom);
            stmt.setInt(5, age);
            stmt.setString(6, type);
            stmt.setString(7, numeroTelephone);
            int rowsAffected = stmt.executeUpdate();
            if (rowsAffected > 0) {
                System.out.println("Utilisateur inséré avec succès : " + email);
                return true;
            } else {
                System.err.println("Échec de l'insertion de l'utilisateur : " + email);
                return false;
            }
        } catch (SQLException e) {
            System.err.println("Erreur SQL lors de l'insertion de l'utilisateur : " + email);
            e.printStackTrace();
            return false;
        }
    }

    @Override
    public boolean signup(Utilisateur utilisateur) {
        String sql = "INSERT INTO utilisateur (nom, prenom, age, type, numeroTelephone, email, password,is_verified, verification_code) VALUES (?, ?, ?, ?, ?, ?, ?,?,?)";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement pstmt = conn.prepareStatement(sql)) {

            pstmt.setString(1, utilisateur.getNom());
            pstmt.setString(2, utilisateur.getPrenom());
            pstmt.setInt(3, utilisateur.getAge());
            pstmt.setString(4, utilisateur.getType());
            pstmt.setString(5, utilisateur.getNumeroTelephone());
            pstmt.setString(6, utilisateur.getEmail());
            pstmt.setString(7, utilisateur.getMotDePasse());
            pstmt.setBoolean(8, false);
            pstmt.setString(9, utilisateur.getVerificationCode());
            int rowsAffected = pstmt.executeUpdate();
            return rowsAffected > 0;
        } catch (SQLException e) {
            e.printStackTrace(); // Tu peux aussi logger ça proprement avec Log4j ou SLF4J
            return false;
        }
    }
    public boolean verifyUser(String email, String verificationCode) {
        String query = "UPDATE utilisateur SET is_verified = true WHERE email = ? AND verification_code = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            stmt.setString(2, verificationCode);
            int rowsAffected = stmt.executeUpdate();
            return rowsAffected > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    @Override
    public boolean update(Utilisateur utilisateur) {
        String query = "UPDATE utilisateur SET nom = ?, prenom = ?, age = ?, numerotelephone = ? WHERE email = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, utilisateur.getNom());
            stmt.setString(2, utilisateur.getPrenom());
            stmt.setInt(3, utilisateur.getAge());
            stmt.setString(4, utilisateur.getNumeroTelephone());
            stmt.setString(5, utilisateur.getEmail());
            int rowsAffected = stmt.executeUpdate();
            return rowsAffected > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }
    public boolean modifierUtilisateur(Utilisateur utilisateur) {
        String query = "UPDATE utilisateur SET email = ?, nom = ?, prenom = ?, age = ?, type = ?, numeroTelephone = ? WHERE id = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, utilisateur.getEmail());
            stmt.setString(2, utilisateur.getNom());
            stmt.setString(3, utilisateur.getPrenom());
            stmt.setInt(4, utilisateur.getAge());
            stmt.setString(5, utilisateur.getType());
            stmt.setString(6, utilisateur.getNumeroTelephone());
            stmt.setInt(7, utilisateur.getId());
            int rowsAffected = stmt.executeUpdate();
            return rowsAffected > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }
    public boolean supprimerUtilisateur(int id) {
        String query = "DELETE FROM utilisateur WHERE id = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setInt(1, id);
            int rowsAffected = stmt.executeUpdate();
            return rowsAffected > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }

    @Override
    public Utilisateur login(String email, String motDePasse) {
        String sql = "SELECT * FROM utilisateur WHERE email = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement pstmt = conn.prepareStatement(sql)) {

            pstmt.setString(1, email);

            try (ResultSet rs = pstmt.executeQuery()) {
                if (rs.next()) {
                    String hashedPassword = rs.getString("password"); // récupère le mot de passe haché
                    if (PasswordHasher.checkPassword(motDePasse, hashedPassword)) {
                        Utilisateur utilisateur = new Utilisateur();
                        utilisateur.setId(rs.getInt("id"));
                        utilisateur.setNom(rs.getString("nom"));
                        utilisateur.setPrenom(rs.getString("prenom"));
                        utilisateur.setAge(rs.getInt("age"));
                        utilisateur.setType(rs.getString("type"));
                        utilisateur.setNumeroTelephone(rs.getString("numeroTelephone"));
                        utilisateur.setEmail(rs.getString("email"));
                        utilisateur.setMotDePasse(hashedPassword);
                        utilisateur.setVerified(rs.getBoolean("is_verified"));// facultatif, tu peux l’omettre si tu ne veux pas stocker le mot de passe dans l’objet
                        return utilisateur;
                    }
                }
            }

        } catch (SQLException e) {
            e.printStackTrace();
        }
        return null;
    }
    // Nouvelle méthode pour vérifier si un utilisateur est déjà vérifié
    public boolean isUserVerified(String email) {
        String query = "SELECT is_verified FROM utilisateur WHERE email = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return rs.getBoolean("is_verified");
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return false;
    }
    public boolean emailExiste(String email) {
        String query = "SELECT COUNT(*) FROM utilisateur WHERE email = ?";
        try (Connection conn = dataSource.getCnx(); // Assurez-vous que cette méthode existe
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return rs.getInt(1) > 0; // Retourne true si l'e-mail existe
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return false; // Retourne false en cas d'erreur ou si l'e-mail n'existe pas
    }
    public String getUserType(String email) {
        if (email == null || email.trim().isEmpty()) {
            return null;
        }

        String query = "SELECT type FROM utilisateur WHERE email = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                String userType = rs.getString("type");
                if (userType == null) {
                    System.err.println("Le type est NULL pour l'utilisateur : " + email);
                    return null;
                }
                return userType.trim();
            } else {
                System.out.println("Utilisateur non trouvé : " + email);
                return null;
            }
        } catch (SQLException e) {
            System.err.println("Erreur lors de la récupération du type pour : " + email);
            e.printStackTrace();
            return null;
        }
    }

    @Override
    public boolean isSessionActive() {
        // À implémenter si tu gères une session côté application
        return false;
    }


    @Override
    public void logout() {
        // À implémenter si tu veux réinitialiser la session utilisateur
    }



    // Générer et stocker un code de réinitialisation
    public String genererCodeReinitialisation(String email) {
        String code = UUID.randomUUID().toString();
        LocalDateTime now = LocalDateTime.now();
        LocalDateTime expiresAt = now.plus(15, ChronoUnit.MINUTES); // Expire dans 15 minutes

        String query = "INSERT INTO reset_codes (email, code, expires_at) VALUES (?, ?, ?)";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            stmt.setString(2, code);
            stmt.setTimestamp(3, java.sql.Timestamp.valueOf(expiresAt));
            stmt.executeUpdate();
            return code;
        } catch (SQLException e) {
            e.printStackTrace();
            return null;
        }
    }

    // Vérifier un code de réinitialisation
    public boolean verifierCodeReinitialisation(String email, String code) {
        String query = "SELECT expires_at, used FROM reset_codes WHERE email = ? AND code = ? AND used = FALSE";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            stmt.setString(2, code);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                LocalDateTime expiresAt = rs.getTimestamp("expires_at").toLocalDateTime();
                if (LocalDateTime.now().isBefore(expiresAt)) {
                    return true; // Code valide et non expiré
                }
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }
        return false;
    }

    // Marquer un code comme utilisé
    public void marquerCodeCommeUtilise(String email, String code) {
        String query = "UPDATE reset_codes SET used = TRUE WHERE email = ? AND code = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, email);
            stmt.setString(2, code);
            stmt.executeUpdate();
        } catch (SQLException e) {
            e.printStackTrace();
        }
    }

    // Mettre à jour le mot de passe
    public boolean mettreAJourMotDePasse(String email, String nouveauMotDePasse) {
        // Hacher le mot de passe avec jBCrypt
        String hashedPassword = BCrypt.hashpw(nouveauMotDePasse, BCrypt.gensalt(10));

        String query = "UPDATE utilisateur SET password = ? WHERE email = ?";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query)) {
            stmt.setString(1, hashedPassword); // Enregistrer le mot de passe haché
            stmt.setString(2, email);
            int rows = stmt.executeUpdate();
            return rows > 0;
        } catch (SQLException e) {
            e.printStackTrace();
            return false;
        }
    }
}
