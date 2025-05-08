package controller;

import entities.RendezVous;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.stage.Stage;
import services.RendezVousService;
import entities.Service;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.layout.HBox;
import javafx.scene.layout.StackPane;

import java.io.IOException;
import java.sql.Timestamp;
import java.time.LocalDate;
import java.time.LocalDateTime;
import java.time.LocalTime;

public class FrontModifierRendezVousController {

    @FXML private TextField nomClientField, titleField, lieuField, adresseField, telephoneField;
    @FXML private DatePicker startDatePicker, endDatePicker;
    @FXML private TextField startHourField, endHourField;
    @FXML private Button btnModifier;

    private RendezVous rendezVous;
    private final RendezVousService rendezVousService = new RendezVousService();

    public void setRendezVous(RendezVous rv) {
        if (rv == null) {
            showAlert(Alert.AlertType.ERROR, "Rendez-vous invalide");
            return;
        }
        
        this.rendezVous = rv;

        try {
            // Initialiser les champs
            nomClientField.setText(rv.getNomClient());
            titleField.setText(rv.getTitle());
            lieuField.setText(rv.getLieu());
            adresseField.setText(rv.getAdresse());
            telephoneField.setText(rv.getTelephone());

            if (rv.getStart() != null) {
                LocalDateTime start = rv.getStart().toLocalDateTime();
                startDatePicker.setValue(start.toLocalDate());
                startHourField.setText(start.toLocalTime().toString());
            }

            if (rv.getEnd() != null) {
                LocalDateTime end = rv.getEnd().toLocalDateTime();
                endDatePicker.setValue(end.toLocalDate());
                endHourField.setText(end.toLocalTime().toString());
            }
        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur lors de l'initialisation des champs: " + e.getMessage());
            e.printStackTrace();
        }
    }

    @FXML
    private void handleUpdate() {
        try {
            // First, verify database connection and table structure
            rendezVousService.testConnection();
            rendezVousService.verifyTableStructure();
            
            // Validate required fields
            if (nomClientField.getText().isEmpty() || titleField.getText().isEmpty() || 
                lieuField.getText().isEmpty() || adresseField.getText().isEmpty() || 
                telephoneField.getText().isEmpty() || startDatePicker.getValue() == null || 
                endDatePicker.getValue() == null || startHourField.getText().isEmpty() || 
                endHourField.getText().isEmpty()) {
                showAlert(Alert.AlertType.ERROR, "Tous les champs sont obligatoires.");
                return;
            }

            // Create a new RendezVous object to ensure all fields are properly set
            RendezVous updatedRendezVous = new RendezVous(
                rendezVous.getId(),           // Preserve the original ID
                rendezVous.getServicesId(),   // Preserve the original services_id
                nomClientField.getText(),
                titleField.getText(),
                lieuField.getText(),
                adresseField.getText(),
                null,  // Will set timestamps below
                null,  // Will set timestamps below
                telephoneField.getText()
            );

            LocalDateTime start;
            LocalDateTime end;
            
            try {
                start = LocalDateTime.of(startDatePicker.getValue(), LocalTime.parse(startHourField.getText()));
                end = LocalDateTime.of(endDatePicker.getValue(), LocalTime.parse(endHourField.getText()));
            } catch (Exception e) {
                showAlert(Alert.AlertType.ERROR, "Format d'heure invalide. Utilisez le format HH:mm");
                return;
            }

            if (end.isBefore(start)) {
                showAlert(Alert.AlertType.ERROR, "❌ La date de fin doit être après la date de début.");
                return;
            }

            updatedRendezVous.setStart(Timestamp.valueOf(start));
            updatedRendezVous.setEnd(Timestamp.valueOf(end));

            // If there's a service object, preserve it
            if (rendezVous.getService() != null) {
                updatedRendezVous.setService(rendezVous.getService());
            }

            boolean success = rendezVousService.update(updatedRendezVous);
            
            if (success) {
                showAlert(Alert.AlertType.INFORMATION, "✅ Rendez-vous modifié avec succès !");
                // Fermer la fenêtre
                ((Stage) btnModifier.getScene().getWindow()).close();
            } else {
                showAlert(Alert.AlertType.ERROR, "❌ Échec de la modification du rendez-vous.");
            }

        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur lors de la modification : " + e.getMessage());
            e.printStackTrace();
        }
    }

    @FXML
    private void navigateToFormRendezVous() {
        navigateTo("/FormRendezVous.fxml");
    }

    @FXML
    private void navigateToFrontRendez() {
        navigateTo("/FrontRendez.fxml");
    }

    @FXML
    private void navigateToFrontRendezVousList() {
        navigateTo("/FrontRendezVousList.fxml");
    }

    @FXML
    private void navigateToFrontRendezVousCombined() {
        navigateTo("/FrontRendezVousCombined.fxml");
    }

    @FXML
    private void goHome() {
        navigateTo("/gui/homepage.fxml");
    }

    private void navigateTo(String fxmlPath) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource(fxmlPath));
            Parent root = loader.load();
            Stage stage = (Stage) btnModifier.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.show();
        } catch (IOException e) {
            showAlert("Erreur de navigation: " + e.getMessage());
            e.printStackTrace();
        }
    }

    private void showAlert(Alert.AlertType type, String msg) {
        Alert alert = new Alert(type);
        alert.setTitle(type == Alert.AlertType.INFORMATION ? "Succès" : "Erreur");
        alert.setContentText(msg);
        alert.showAndWait();
    }
    
    // Maintain backward compatibility
    private void showAlert(String msg) {
        showAlert(Alert.AlertType.INFORMATION, msg);
    }
}
