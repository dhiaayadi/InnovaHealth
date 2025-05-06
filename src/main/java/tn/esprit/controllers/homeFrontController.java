package tn.esprit.controllers;

import entities.Notification;
import entities.User;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.ListCell;
import javafx.stage.Stage;
import services.NotificationService;

import java.io.IOException;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.List;

import javafx.animation.KeyFrame;
import javafx.animation.KeyValue;
import javafx.animation.ScaleTransition;
import javafx.animation.Timeline;
import javafx.scene.control.Label;
import javafx.scene.layout.AnchorPane;
import javafx.util.Duration;

public class homeFrontController extends BaseController {
    private User currentUser;



    // Field declarations removed as they are inherited from BaseController

    @FXML
    @Override
    public void openRendezVous(ActionEvent event) {
        try {
            Parent root = FXMLLoader.load(getClass().getResource("/FrontRendezVousList.fxml"));

            Scene scene = new Scene(root);
            Stage stage = (Stage) btnRendezVous.getScene().getWindow();
            stage.setScene(scene);
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    @Override
    public void handleReclamationButtonAction(ActionEvent event) {
        try {
            Parent root = FXMLLoader.load(getClass().getResource("/Reclamation/client/IndexReclamation.fxml"));
            Scene scene = new Scene(root);
            Stage stage = (Stage) reclamationButton.getScene().getWindow();
            stage.setScene(scene);
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    @Override
    public void handleDossierMedicalAction(ActionEvent event) {
        try {
            Parent root = FXMLLoader.load(getClass().getResource("/DossierMedicale/AddDossierMedicale.fxml"));
            Scene scene = new Scene(root);
            Stage stage = (Stage) dossierMedicalButton.getScene().getWindow();
            stage.setScene(scene);
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }


    @FXML
    public void initialize() {  // Remove @Override since initialize() is not defined in BaseController
        userMenu.setVisible(false);
        notificationService = new NotificationService();  // Initialize service
        setupNotifications();
    }

    private void setupNotifications() {
        notificationMenu.setLayoutX(950);
        notificationMenu.setLayoutY(80);
        
        // Set up cell factory to display notifications properly
        notificationList.setCellFactory(param -> new ListCell<Notification>() {
            private final SimpleDateFormat dateFormat = new SimpleDateFormat("dd/MM/yyyy HH:mm");
            
            @Override
            protected void updateItem(Notification item, boolean empty) {
                super.updateItem(item, empty);
                if (empty || item == null) {
                    setText(null);
                } else {
                    String message = item.getMessage() != null ? item.getMessage() : "No message";
                    String date = item.getDate() != null ? dateFormat.format(item.getDate()) : "No date";
                    setText(message + "\n" + date);
                    setWrapText(true);  // Enable text wrapping
                }
            }
        });
        
        updateNotificationBadge();
    }

    @FXML
    private void handleNotificationClick() {
        try {
            if (!notificationMenu.isVisible()) {
                notificationList.getItems().clear();
                List<Notification> notifications = notificationService.getLastNotifications();
                
                if (!notifications.isEmpty()) {
                    notifications.forEach(n -> notificationList.getItems().add(n));
                } else {
                    Notification emptyNotif = new Notification(
                        "Aucune nouvelle notification",
                        new Date(),
                        false
                    );
                    notificationList.getItems().add(emptyNotif);
                }
                
                notificationMenu.setVisible(true);
                updateNotificationBadge();
            } else {
                notificationMenu.setVisible(false);
            }
        } catch (Exception e) {
            System.err.println("Error loading notifications: " + e.getMessage());
            e.printStackTrace();
            // Show empty state
            notificationList.getItems().clear();
            Notification errorNotif = new Notification(
                "Erreur lors du chargement des notifications",
                new Date(),
                false
            );
            notificationList.getItems().add(errorNotif);
        }
    }

    @FXML
    private void markAllAsRead(ActionEvent event) {  // Updated signature to include event parameter
        try {
            notificationService.markAllAsRead();
            notificationList.getItems().clear();
            notificationBadge.setVisible(false);
            notificationMenu.setVisible(false);
            
            // Show success message
            showNotificationFeedback("✅ Toutes les notifications ont été marquées comme lues");
        } catch (Exception e) {
            System.err.println("Error marking notifications as read: " + e.getMessage());
            e.printStackTrace();
            showNotificationFeedback("❌ Erreur lors de la mise à jour des notifications");
        }
    }
    
    private void showNotificationFeedback(String message) {
        try {
            Label feedbackLabel = new Label(message);
            feedbackLabel.getStyleClass().add("notification-feedback");
            
            // Position the feedback at the top of the screen
            AnchorPane.setTopAnchor(feedbackLabel, 10.0);
            AnchorPane.setRightAnchor(feedbackLabel, 10.0);
            
            // Add to the scene
            AnchorPane root = (AnchorPane) notificationMenu.getScene().getRoot();
            root.getChildren().add(feedbackLabel);
            
            // Remove after 3 seconds
            Timeline timeline = new Timeline(
                new KeyFrame(Duration.ZERO, new KeyValue(feedbackLabel.opacityProperty(), 0)),
                new KeyFrame(Duration.seconds(0.5), new KeyValue(feedbackLabel.opacityProperty(), 1)),
                new KeyFrame(Duration.seconds(2.5), new KeyValue(feedbackLabel.opacityProperty(), 1)),
                new KeyFrame(Duration.seconds(3), new KeyValue(feedbackLabel.opacityProperty(), 0))
            );
            timeline.setOnFinished(e -> root.getChildren().remove(feedbackLabel));
            timeline.play();
        } catch (Exception e) {
            System.err.println("Error showing notification feedback: " + e.getMessage());
            e.printStackTrace();
        }
    }

    private void updateNotificationBadge() {
        try {
            int unreadCount = notificationService.getUnreadCount();
            if (unreadCount > 0) {
                notificationBadge.setText("+" + unreadCount);
                notificationBadge.setVisible(true);
                
                // Add bounce animation for new notifications
                ScaleTransition scaleTransition = new ScaleTransition(Duration.millis(200), notificationBadge);
                scaleTransition.setFromX(1.0);
                scaleTransition.setFromY(1.0);
                scaleTransition.setToX(1.2);
                scaleTransition.setToY(1.2);
                scaleTransition.setCycleCount(2);
                scaleTransition.setAutoReverse(true);
                scaleTransition.play();
            } else {
                notificationBadge.setVisible(false);
            }
        } catch (Exception e) {
            System.err.println("Error updating notification badge: " + e.getMessage());
            e.printStackTrace();
            notificationBadge.setVisible(false);
        }
    }

    @FXML
    @Override
    public void handleUserButtonAction(ActionEvent event) {
        super.handleUserButtonAction(event);
        notificationMenu.setVisible(false);  // Additional behavior
    }
    public  void setUser(User user) {
        this.currentUser = user;
    }

    // Removed duplicate markAllAsRead method
} 