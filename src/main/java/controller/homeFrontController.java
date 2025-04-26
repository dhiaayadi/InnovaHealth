package controller;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.control.ListView;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;
import services.NotificationService;
import utils.MyDB;

// Remplace cette importation si tu utilises une classe Notification personnalisée
import entities.Notification;

import java.io.IOException;
import java.util.List;

public class homeFrontController {

    @FXML private Button formationButton;
    @FXML private Button rendezVousButton;
    @FXML private Button gestionSuiviButton;
    @FXML private Button userButton;
    @FXML private VBox userMenu;
    @FXML private Button editProfileButton;
    @FXML private Button logoutButton;
    @FXML private Button notifyBtn;
    @FXML private Label notificationBadge;
    @FXML private VBox notificationMenu;
    @FXML private ListView<Notification> notificationList;

    private final NotificationService notificationService = new NotificationService(MyDB.getInstance()); // Corrected here
    private boolean notificationsLoaded = false;

    @FXML
    public void initialize() {
        userMenu.setVisible(false);
        setupNotifications();
    }

    private void setupNotifications() {
        notificationMenu.setLayoutX(950);
        notificationMenu.setLayoutY(80);
        updateNotificationBadge();
    }

    @FXML
    private void handleNotificationClick() {
        if (!notificationMenu.isVisible()) {
            loadNotifications();
            notificationMenu.setVisible(true);
            markAllAsRead();

            // Ajout manuel d'une notification
            Notification nouvelleNotification = new Notification();
            nouvelleNotification.setContenu("Une nouvelle formation est ajoutée !");
            notificationList.getItems().add(0, nouvelleNotification);  // Add new notification manually
            notificationService.ajouter(nouvelleNotification);  // Save to DB
            updateNotificationBadge();  // Update the badge
        } else {
            notificationMenu.setVisible(false);
        }
    }

    private void loadNotifications() {
        if (!notificationsLoaded) {
            List<Notification> notifications = notificationService.getUnreadNotifications();
            notificationList.getItems().setAll(notifications);
            notificationsLoaded = true;
        }
    }

    @FXML
    private void markAllAsRead() {
        notificationList.getItems().clear(); // Clear the list
        notificationBadge.setVisible(false); // Hide the red badge
        notificationService.markAllAsRead(); // Mark all as read in the DB
    }

    private void updateNotificationBadge() {
        int unreadCount = notificationService.getUnreadCount();
        if (unreadCount > 0) {
            notificationBadge.setText(String.valueOf(unreadCount));
            notificationBadge.setVisible(true);
        } else {
            notificationBadge.setVisible(false);
        }
    }

    @FXML
    private void handleFormationButtonAction() {
        loadView("/gui/listFormationFront.fxml");
    }

    @FXML
    private void handleRendezVousButtonAction() {
        System.out.println("Rendez_Vous cliqué");
        // loadView("/RendezVous.fxml");
    }

    @FXML
    private void handleGestionSuiviButtonAction() {
        System.out.println("Gestion de suivi cliqué");
        // loadView("/GestionSuivi.fxml");
    }

    @FXML
    private void handleUserButtonAction() {
        userMenu.setVisible(!userMenu.isVisible());
    }

    @FXML
    private void handleEditProfileAction() {
        System.out.println("Modifier profil cliqué");
        // loadView("/EditProfile.fxml");
    }

    @FXML
    private void handleLogoutAction() {
        System.out.println("Déconnexion cliquée");
        // loadView("/Login.fxml");
    }

    private void loadView(String fxmlPath) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource(fxmlPath));
            Parent root = loader.load();
            Stage stage = (Stage) formationButton.getScene().getWindow();
            Scene scene = new Scene(root, 1233, 760);
            stage.setScene(scene);
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            System.err.println("Error loading FXML file: " + fxmlPath);
        }
    }
}
