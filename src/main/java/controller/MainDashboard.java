package controller;

import javafx.animation.FadeTransition;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Node;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.layout.VBox;
import javafx.scene.layout.AnchorPane;
import javafx.stage.Stage;
import javafx.util.Duration;
import util.SessionManager;

import java.io.IOException;
import java.net.URL;

public class MainDashboard {

    @FXML private VBox navButtonsContainer;
    @FXML private Button dashboardBtn;
    @FXML private VBox dashboardSubMenu;
    @FXML private Button utilisateursBtn;
    @FXML private VBox utilisateursSubMenu;
    @FXML private Button gestionOffreBtn;
    @FXML private VBox gestionOffreSubMenu;

    private Button offresBtn;
    private Button sponsorsBtn;
    private Button commandesBtn;
    @FXML private Button statistiquesBtn;
    @FXML private VBox statistiquesSubMenu;
    @FXML private Button logoutBtn;
    @FXML private AnchorPane contentPane;

    private boolean navVisible = true;
    private boolean dashboardMenuVisible = false;
    private boolean utilisateursMenuVisible = false;
    private boolean gestionOffreMenuVisible = false;
    private boolean statistiquesMenuVisible = false;
    private Stage primaryStage;

    public void setPrimaryStage(Stage primaryStage) {
        this.primaryStage = primaryStage;
    }

    @FXML
    public void initialize() {
        initializeGestionOffreSubMenu();
        afficherAdminDashboard();
        navVisible = true;
        navButtonsContainer.setOpacity(1.0);
        navButtonsContainer.setDisable(false);
    }

    private void initializeGestionOffreSubMenu() {


        offresBtn = new Button("  Offres");
        offresBtn.setPrefHeight(53.0);
        offresBtn.setPrefWidth(460.0);
        offresBtn.getStyleClass().add("nav-btn");
        offresBtn.setOnAction(this::afficherOffres);

        sponsorsBtn = new Button("  Sponsors");
        sponsorsBtn.setPrefHeight(53.0);
        sponsorsBtn.setPrefWidth(460.0);
        sponsorsBtn.getStyleClass().add("nav-btn");
        sponsorsBtn.setOnAction(this::afficherSponsors);

        commandesBtn = new Button("  Commandes");
        commandesBtn.setPrefHeight(53.0);
        commandesBtn.setPrefWidth(460.0);
        commandesBtn.getStyleClass().add("nav-btn");
        commandesBtn.setOnAction(this::afficherCommandes);

        gestionOffreSubMenu.getChildren().addAll(offresBtn, sponsorsBtn, commandesBtn);
    }

    @FXML
    private void toggleNavigation() {
        navVisible = !navVisible;
        FadeTransition fade = new FadeTransition(Duration.millis(300), navButtonsContainer);
        fade.setFromValue(navVisible ? 0 : 1);
        fade.setToValue(navVisible ? 1 : 0);
        navButtonsContainer.setDisable(!navVisible);
        fade.play();
    }
    @FXML
    private void toggleDashboardMenu() {
        dashboardMenuVisible = !dashboardMenuVisible;
        dashboardSubMenu.setVisible(dashboardMenuVisible);
        dashboardSubMenu.setManaged(dashboardMenuVisible);
        closeOtherMenus("dashboard");
        applyFade(dashboardSubMenu, dashboardMenuVisible);
    }

    @FXML
    private void toggleUtilisateursMenu() {
        utilisateursMenuVisible = !utilisateursMenuVisible;
        utilisateursSubMenu.setVisible(utilisateursMenuVisible);
        utilisateursSubMenu.setManaged(utilisateursMenuVisible);
        closeOtherMenus("utilisateurs");
        applyFade(utilisateursSubMenu, utilisateursMenuVisible);
    }

    @FXML
    private void toggleGestionOffreMenu() {
        gestionOffreMenuVisible = !gestionOffreMenuVisible;
        gestionOffreSubMenu.setVisible(gestionOffreMenuVisible);
        gestionOffreSubMenu.setManaged(gestionOffreMenuVisible);
        closeOtherMenus("gestionOffre");
        applyFade(gestionOffreSubMenu, gestionOffreMenuVisible);
    }

    @FXML
    private void toggleStatistiquesMenu() {
        statistiquesMenuVisible = !statistiquesMenuVisible;
        statistiquesSubMenu.setVisible(statistiquesMenuVisible);
        statistiquesSubMenu.setManaged(statistiquesMenuVisible);
        closeOtherMenus("statistiques");
        applyFade(statistiquesSubMenu, statistiquesMenuVisible);
    }

    private void closeOtherMenus(String currentMenu) {
        if (!currentMenu.equals("dashboard")) {
            dashboardMenuVisible = false;
            dashboardSubMenu.setVisible(false);
            dashboardSubMenu.setManaged(false);
        }
        if (!currentMenu.equals("utilisateurs")) {
            utilisateursMenuVisible = false;
            utilisateursSubMenu.setVisible(false);
            utilisateursSubMenu.setManaged(false);
        }
        if (!currentMenu.equals("gestionOffre")) {
            gestionOffreMenuVisible = false;
            gestionOffreSubMenu.setVisible(false);
            gestionOffreSubMenu.setManaged(false);
        }
        if (!currentMenu.equals("statistiques")) {
            statistiquesMenuVisible = false;
            statistiquesSubMenu.setVisible(false);
            statistiquesSubMenu.setManaged(false);
        }
    }

    private void applyFade(VBox menu, boolean isVisible) {
        FadeTransition fade = new FadeTransition(Duration.millis(300), menu);
        fade.setFromValue(isVisible ? 0 : 1);
        fade.setToValue(isVisible ? 1 : 0);
        fade.play();
    }

    @FXML
    public void handleLogout() {
        SessionManager.clearSession();
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/login.fxml"));
            Parent root = loader.load();
            if (primaryStage != null) {
                primaryStage.getScene().setRoot(root);
                primaryStage.setTitle("Connexion");
            } else {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Stage principal non défini.");
            }
        } catch (IOException e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de charger la page de connexion: " + e.getMessage());
        }
    }

    // Dashboard Sub-Menu Actions
    @FXML
    public void afficherAdminDashboard() {
        loadContent("/admin_dashboard.fxml", "Tableau de Bord Admin");
    }

    // Utilisateurs Sub-Menu Actions
    @FXML
    public void openGestionUtilisateurs() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/gestion_utilisateurs.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) utilisateursBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Gestion des Utilisateurs");
            stage.show();
        } catch (IOException e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de charger la page de gestion des utilisateurs: " + e.getMessage());
        }
    }

    // Gestion Offre Sub-Menu Actions
    @FXML
    public void afficherOffres(ActionEvent actionEvent) {
        try {
            URL fxmlUrl = getClass().getResource("/offre_ajout.fxml");
            if (fxmlUrl == null) {
                throw new IOException("Fichier FXML introuvable");
            }

            FXMLLoader loader = new FXMLLoader(fxmlUrl);
            Parent root = loader.load();

            if (primaryStage == null) {
                primaryStage = (Stage) ((Node) actionEvent.getSource()).getScene().getWindow();
            }

            OffreController controller = loader.getController();
            controller.setPrimaryStage(primaryStage);

            Scene scene = primaryStage.getScene();
            if (scene == null) {
                scene = new Scene(root);
                primaryStage.setScene(scene);
            } else {
                scene.setRoot(root);
            }

            primaryStage.setTitle("Gestion des Offres");
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur",
                    "Erreur lors du chargement: " + e.getMessage());
        }
    }

    @FXML
    public void afficherSponsors(ActionEvent event) {
        try {
            if (primaryStage == null && event.getSource() instanceof Node) {
                Node node = (Node) event.getSource();
                primaryStage = (Stage) node.getScene().getWindow();
            }

            FXMLLoader loader = new FXMLLoader(getClass().getResource("/ajouter_sponsor.fxml"));
            Parent root = loader.load();

            Scene scene = primaryStage.getScene();
            if (scene == null) {
                scene = new Scene(root);
                primaryStage.setScene(scene);
            } else {
                scene.setRoot(root);
            }

            primaryStage.setTitle("Gestion des Sponsors");
            primaryStage.show();
        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible d'ouvrir la page des sponsors: " + e.getMessage());
        }
    }

    @FXML
    public void afficherCommandes(ActionEvent actionEvent) {
        try {
            if (primaryStage == null && actionEvent.getSource() instanceof Node) {
                Node node = (Node) actionEvent.getSource();
                primaryStage = (Stage) node.getScene().getWindow();
            }

            FXMLLoader loader = new FXMLLoader(getClass().getResource("/ListeCommande.fxml"));
            Parent root = loader.load();

            Scene scene = new Scene(root);
            primaryStage.setScene(scene);
            primaryStage.setTitle("Liste des Commandes");
            primaryStage.show();
        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de charger la page des commandes: " + e.getMessage());
        }
    }

    @FXML
    public void afficherStatistiques(ActionEvent actionEvent) {
        try {
            if (primaryStage == null && actionEvent.getSource() instanceof Node) {
                Node node = (Node) actionEvent.getSource();
                primaryStage = (Stage) node.getScene().getWindow();
            }

            FXMLLoader loader = new FXMLLoader(getClass().getResource("/statistique.fxml"));
            Parent root = loader.load();

            Scene scene = primaryStage.getScene();
            if (scene == null) {
                scene = new Scene(root);
                primaryStage.setScene(scene);
            } else {
                scene.setRoot(root);
            }

            primaryStage.setTitle("Statistiques");
            primaryStage.show();
        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de charger la page des stats: " + e.getMessage());
        }
    }

    private void loadContent(String fxmlPath, String title) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource(fxmlPath));
            Parent root = loader.load();
            contentPane.getChildren().setAll(root);
            AnchorPane.setTopAnchor(root, 0.0);
            AnchorPane.setBottomAnchor(root, 0.0);
            AnchorPane.setLeftAnchor(root, 0.0);
            AnchorPane.setRightAnchor(root, 0.0);
            if (primaryStage != null) {
                primaryStage.setTitle(title);
            } else {
                System.err.println("Warning: primaryStage is null, cannot set title: " + title);
            }
        } catch (IOException e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de charger la page: " + e.getMessage());
        }
    }

    private void showAlert(Alert.AlertType type, String title, String message) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}