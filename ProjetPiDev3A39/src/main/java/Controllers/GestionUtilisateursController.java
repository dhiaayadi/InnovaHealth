package Controllers;

import entite.Utilisateur;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.layout.HBox;
import javafx.stage.Stage;
import service.UtilisateurService;
import util.DataSource;
import util.SessionManager;

import java.io.IOException;
import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;

public class GestionUtilisateursController {

    @FXML
    private Label lblBienvenue;

    @FXML
    private TextField emailField;
    private boolean isEmailValid(String email) {
        return email.matches("^[A-Za-z0-9+_.-]+@[A-Za-z0-9.-]+$");
    }

    @FXML
    private PasswordField passwordField;

    @FXML
    private TextField nomField;

    @FXML
    private TextField prenomField;

    @FXML
    private TextField ageField;

    @FXML
    private ComboBox<String> typeCombo;

    @FXML
    private TextField numeroTelephoneField;
    private boolean isPhoneValid(String phone) {
        return phone.matches("^\\d{8}$");
    }

    @FXML
    private TableView<Utilisateur> utilisateurTable;

    @FXML
    private TableColumn<Utilisateur, Integer> idColumn;

    @FXML
    private TableColumn<Utilisateur, String> emailColumn;

    @FXML
    private TableColumn<Utilisateur, String> nomColumn;

    @FXML
    private TableColumn<Utilisateur, String> prenomColumn;

    @FXML
    private TableColumn<Utilisateur, Integer> ageColumn;

    @FXML
    private TableColumn<Utilisateur, String> typeColumn;

    @FXML
    private TableColumn<Utilisateur, String> numeroTelephoneColumn;

    @FXML
    private TableColumn<Utilisateur, Void> actionColumn;
    @FXML
    private Button dashboardBtn;
    @FXML
    private Button utilisateursBtn;

    private UtilisateurService utilisateurService = new UtilisateurService();
    private ObservableList<Utilisateur> utilisateurList = FXCollections.observableArrayList();
    private final DataSource dataSource = DataSource.getInstance();


    @FXML
    private void initialize() {
        // Afficher le message de bienvenue
        if (SessionManager.getCurrentUser() != null) {
            String nom = SessionManager.getCurrentUser().getNom();
            lblBienvenue.setText("Bienvenue, " + nom + " !");
        }

        // Associer les colonnes du tableau aux propriétés de l'entité Utilisateur
        idColumn.setCellValueFactory(cellData -> cellData.getValue().idProperty().asObject());
        emailColumn.setCellValueFactory(cellData -> cellData.getValue().emailProperty());
        nomColumn.setCellValueFactory(cellData -> cellData.getValue().nomProperty());
        prenomColumn.setCellValueFactory(cellData -> cellData.getValue().prenomProperty());
        ageColumn.setCellValueFactory(cellData -> cellData.getValue().ageProperty().asObject());
        typeColumn.setCellValueFactory(cellData -> cellData.getValue().typeProperty());
        numeroTelephoneColumn.setCellValueFactory(cellData -> cellData.getValue().numeroTelephoneProperty());
        actionColumn.setCellFactory(param -> new TableCell<>() {
            private final Button modifierButton = new Button("Modifier");
            private final Button supprimerButton = new Button("Supprimer");
            private final HBox hbox = new HBox(modifierButton, supprimerButton);

            {
                hbox.setSpacing(10);
                modifierButton.setStyle("-fx-background-color: #4CAF50; -fx-text-fill: white;");
                supprimerButton.setStyle("-fx-background-color: #F44336; -fx-text-fill: white;");

                modifierButton.setOnAction(event -> {
                    Utilisateur utilisateur = getTableView().getItems().get(getIndex());
                    try {
                        FXMLLoader loader = new FXMLLoader(getClass().getResource("/modifier_utilisateur.fxml"));
                        Parent root = loader.load();
                        ModifierUtilisateurController controller = loader.getController();
                        controller.setUtilisateur(utilisateur);
                        Stage stage = (Stage) modifierButton.getScene().getWindow();
                        stage.setScene(new Scene(root));
                        stage.setTitle("Modifier Utilisateur");
                        stage.show();
                    } catch (IOException e) {
                        e.printStackTrace();
                        showAlert("Erreur", "Impossible d'ouvrir la page de modification.");
                    }
                });

                supprimerButton.setOnAction(event -> {
                    Utilisateur utilisateur = getTableView().getItems().get(getIndex());
                    boolean success = utilisateurService.supprimerUtilisateur(utilisateur.getId());
                    if (success) {
                        utilisateurList.remove(utilisateur);
                        showAlert("Succès", "Utilisateur supprimé avec succès !");
                    } else {
                        showAlert("Erreur", "Échec de la suppression de l'utilisateur.");
                    }
                });
            }
            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                if (empty) {
                    setGraphic(null);
                } else {
                    setGraphic(hbox);
                }
            }
        });

        // Charger la liste des utilisateurs
        chargerUtilisateurs();
    }

    @FXML
    private void ajouterUtilisateur() {
        String email = emailField.getText().trim();
        String password = passwordField.getText().trim();
        String nom = nomField.getText().trim();
        String prenom = prenomField.getText().trim();
        String ageText = ageField.getText().trim();
        String type = typeCombo.getValue();
        String numeroTelephone = numeroTelephoneField.getText().trim();

        // Validation des champs
        if (email.isEmpty() || password.isEmpty() || nom.isEmpty() || prenom.isEmpty() || ageText.isEmpty() || type == null || numeroTelephone.isEmpty()) {
            showAlert("Erreur", "Veuillez remplir tous les champs.");
            return;
        }

        // Valider que l'âge est un entier
        int age;
        try {
            age = Integer.parseInt(ageText);
            if (age <= 0) {
                showAlert("Erreur", "L'âge doit être un nombre positif.");
                return;
            }
        } catch (NumberFormatException e) {
            showAlert("Erreur", "L'âge doit être un nombre entier valide.");
            return;
        }
        if (!isEmailValid(email)) {
            showAlert("Email invalide", "Veuillez entrer une adresse email valide.");
            return;
        }
        if (!isPhoneValid(numeroTelephone)) {
            showAlert("Numéro de téléphone invalide", "Le numéro doit contenir exactement 8 chiffres.");
            return;
        }

        // Ajouter l'utilisateur via UtilisateurService
        boolean success = utilisateurService.insererUtilisateur(email, password, nom, prenom, age, type, numeroTelephone);
        if (success) {
            showAlert("Succès", "Utilisateur ajouté avec succès !");
            reinitialiserFormulaire();
            chargerUtilisateurs(); // Rafraîchir le tableau
        } else {
            showAlert("Erreur", "Échec de l'ajout de l'utilisateur. L'email existe peut-être déjà.");
        }
    }

    @FXML
    private void reinitialiserFormulaire() {
        emailField.clear();
        passwordField.clear();
        nomField.clear();
        prenomField.clear();
        ageField.clear();
        typeCombo.setValue(null);
        numeroTelephoneField.clear();
    }
    @FXML
    private void returnToDashboard() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/admin_dashboard.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) dashboardBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Back-office Administrateur");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de retourner au tableau de bord.");
        }
    }

    @FXML
    public void handleLogout() {
        // Supprimer la session
        SessionManager.clearSession();

        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/login.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) dashboardBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Connexion");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de retourner à la page de connexion.");
        }
    }

    private void chargerUtilisateurs() {
        utilisateurList.clear();
        String query = "SELECT * FROM utilisateur";
        try (Connection conn = dataSource.getCnx();
             PreparedStatement stmt = conn.prepareStatement(query);
             ResultSet rs = stmt.executeQuery()) {
            while (rs.next()) {
                Utilisateur utilisateur = new Utilisateur(
                        rs.getInt("id"),
                        rs.getString("nom"),
                        rs.getString("prenom"),
                        rs.getInt("age"),
                        rs.getString("type"),
                        rs.getString("numeroTelephone"),
                        rs.getString("email"),
                        rs.getString("password")
                );
                utilisateurList.add(utilisateur);
            }
            utilisateurTable.setItems(utilisateurList);
        } catch (SQLException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de charger la liste des utilisateurs.");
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