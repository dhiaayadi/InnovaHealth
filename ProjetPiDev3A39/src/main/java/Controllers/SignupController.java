package Controllers;

import entite.PasswordHasher;
import entite.PasswordUtil;
import entite.Utilisateur;
import javafx.animation.FadeTransition;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.image.ImageView;
import javafx.stage.Stage;
import javafx.util.Duration;
import service.EmailService;
import service.UtilisateurService;
import util.SessionManager;

import java.io.IOException;
import java.net.URL;
import java.time.LocalDateTime;
import java.util.ResourceBundle;
import java.util.UUID;

public class SignupController implements Initializable {

    @FXML private TextField txtNom;
    @FXML private TextField txtPrenom;
    @FXML private TextField txtAge;
    @FXML private ComboBox<String> comboType;
    @FXML private TextField txtNumeroTelephone;
    @FXML private TextField txtEmail;
    @FXML private PasswordField pwdMotDePasse;
    @FXML private Button btnSignup;
    @FXML private ImageView logoImage;



    private final UtilisateurService utilisateurService = new UtilisateurService();
    @Override
    public void initialize(URL location, ResourceBundle resources) {

        // Animation de fade-in pour le logo
        FadeTransition fadeTransition = new FadeTransition(Duration.millis(4000), logoImage);
        fadeTransition.setFromValue(0.0);
        fadeTransition.setToValue(1.0);
        fadeTransition.setCycleCount(1);
        fadeTransition.setAutoReverse(false);
        fadeTransition.play();
    }


    private boolean isAgeValid(String ageStr) {
        try {
            int age = Integer.parseInt(ageStr);
            return age > 0;
        } catch (NumberFormatException e) {
            return false;
        }
    }

    private boolean isPhoneValid(String phone) {
        return phone.matches("^\\d{8}$");
    }

    private boolean isEmailValid(String email) {
        return email.matches("^[A-Za-z0-9+_.-]+@[A-Za-z0-9.-]+$");
    }
    private boolean isStrongPassword(String password) {
        // Vérifier la longueur minimale
        if (password.length() < 8) {
            return false;
        }

        // Vérifier les différents types de caractères avec des expressions régulières
        boolean hasUppercase = false;
        boolean hasLowercase = false;
        boolean hasDigit = false;
        boolean hasSpecialChar = false;

        String specialChars = "!@#$%^&*()_+-=[]{}|;:,.<>?";

        for (char c : password.toCharArray()) {
            if (Character.isUpperCase(c)) {
                hasUppercase = true;
            } else if (Character.isLowerCase(c)) {
                hasLowercase = true;
            } else if (Character.isDigit(c)) {
                hasDigit = true;
            } else if (specialChars.indexOf(c) != -1) {
                hasSpecialChar = true;
            }
        }

        return hasUppercase && hasLowercase && hasDigit && hasSpecialChar;
    }

    @FXML
    private void handleSignup() {
        Utilisateur utilisateur = new Utilisateur(0, null,null,0,null,null,null,null); // Ajustez selon votre constructeur
        String nom = txtNom.getText().trim();
        String prenom = txtPrenom.getText().trim();
        String ageStr = txtAge.getText().trim();
        String type = comboType.getValue();
        String phone = txtNumeroTelephone.getText().trim();
        String email = txtEmail.getText().trim();
        String plainPassword = pwdMotDePasse.getText().trim();

        // Validation des champs
        if (email.isEmpty() || plainPassword.isEmpty() || nom.isEmpty() || prenom.isEmpty() || ageStr.isEmpty() || type == null || phone.isEmpty()) {
            showAlert("Erreur", "Veuillez remplir tous les champs.");
            return;
        }

        utilisateur.setNom(nom);
        utilisateur.setPrenom(prenom);

        if (!isAgeValid(ageStr)) {
            showAlert("Âge invalide", "L'âge doit être un nombre entier positif.");
            return;
        }
        utilisateur.setAge(Integer.parseInt(ageStr));

        utilisateur.setType(type);

        if (!isPhoneValid(phone)) {
            showAlert("Numéro de téléphone invalide", "Le numéro doit contenir exactement 8 chiffres.");
            return;
        }
        utilisateur.setNumeroTelephone(phone);

        if (!isEmailValid(email)) {
            showAlert("Email invalide", "Veuillez entrer une adresse email valide.");
            return;
        }

        // Vérifier si l'email existe déjà
        if (utilisateurService.emailExiste(email)) {
            showAlert("Erreur", "Cet email est déjà utilisé. Veuillez en choisir un autre.");
            return;
        }
        utilisateur.setEmail(email);
        // Vérifier la force du mot de passe
        if (!isStrongPassword(plainPassword)) {
            showAlert("Erreur", "Le mot de passe doit contenir au moins 8 caractères, incluant une majuscule, une minuscule, un chiffre et un caractère spécial (!@#$%^&*()_+-=[]{}|;:,.<>?)");
            return;
        }

        String hashedPassword = PasswordUtil.hashPassword(plainPassword);
        utilisateur.setMotDePasse(hashedPassword);
        utilisateur.setVerified(false);
        String verificationCode = UUID.randomUUID().toString();
        utilisateur.setVerificationCode(verificationCode);

        utilisateur.setCreatedAt(LocalDateTime.now());
        boolean registered = utilisateurService.signup(utilisateur);
        if (registered) {
            Utilisateur savedUser = utilisateurService.getUtilisateurByEmail(email);
            if (savedUser != null) {
                SessionManager.setCurrentUser(savedUser);
            }
            // Envoyer un email de vérification
            boolean emailSent = EmailService.sendVerificationEmail(email, verificationCode);
            if (emailSent) {
                showAlert("Succès", "Inscription réussie ! Un email de vérification a été envoyé à " + email + ". Veuillez entrer le code reçu pour vérifier votre compte.");
                goToVerify();
            } else {
                showAlert("Erreur", "Inscription réussie, mais échec de l'envoi de l'email de vérification. Veuillez contacter l'administrateur.");
            }
        } else {
            showAlert("Erreur", "Échec de l'inscription. Veuillez réessayer.");
        }
    }

    @FXML
    private void goToVerify() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/verify.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) txtEmail.getScene().getWindow();
            stage.setMaximized(true);
            stage.setScene(new Scene(root));
            stage.setTitle("Vérification du compte");
            stage.setMaximized(true);
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de charger la page de vérification.");
        }
    }

    private void showAlert(String titre, String message) {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setTitle(titre);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}