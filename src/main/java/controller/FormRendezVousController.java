package controller;

import entite.RendezVous;
import entite.Service;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import service.RendezVousService;
import service.ServiceService;

import java.sql.Timestamp;
import java.time.LocalDate;
import java.time.LocalDateTime;
import java.time.LocalTime;

public class FormRendezVousController {

    @FXML private TextField nomClientField, titleField, lieuField, adresseField, telephoneField;
    @FXML private DatePicker startDatePicker, endDatePicker;
    @FXML private TextField startHourField, endHourField;
    @FXML private ComboBox<Service> serviceComboBox;
    @FXML private Button ajouterButton;

    @FXML private Label nomError, titleError, lieuError, adresseError, telephoneError;
    @FXML private Label serviceError, startDateError, startHourError, endDateError, endHourError;

    private final RendezVousService rendezVousService = new RendezVousService();
    private final ServiceService serviceService = new ServiceService();

    private RendezVous selectedRendezVous = null; // 💡 null = ajout ; non null = modification

    @FXML
    public void initialize() {
        serviceComboBox.getItems().addAll(serviceService.readAll());

        serviceComboBox.setCellFactory(param -> new ListCell<>() {
            @Override
            protected void updateItem(Service item, boolean empty) {
                super.updateItem(item, empty);
                setText(empty || item == null ? "" : item.getNom());
            }
        });

        serviceComboBox.setButtonCell(new ListCell<>() {
            @Override
            protected void updateItem(Service item, boolean empty) {
                super.updateItem(item, empty);
                setText(empty || item == null ? "" : item.getNom());
            }
        });
    }

    @FXML
    private void handleAddRendezVous() {
        resetFieldStyles();
        boolean isValid = true;

        String nom = nomClientField.getText().trim();
        String titre = titleField.getText().trim();
        String lieu = lieuField.getText().trim();
        String adresse = adresseField.getText().trim();
        String telephone = telephoneField.getText().trim();
        Service selectedService = serviceComboBox.getValue();
        LocalDate startDate = startDatePicker.getValue();
        LocalDate endDate = endDatePicker.getValue();
        LocalTime startTime = null;
        LocalTime endTime = null;

        // 🔍 VALIDATIONS
        if (nom.isEmpty()) {
            showError(nomClientField, nomError, "Le nom du client est requis.");
            isValid = false;
        } else if (!nom.matches("[a-zA-Zàâçéèêëîïôûùüÿñæœ\\s]+")) {
            showError(nomClientField, nomError, "Seules les lettres sont autorisées.");
            isValid = false;
        }

        if (titre.isEmpty()) {
            showError(titleField, titleError, "Le titre est requis.");
            isValid = false;
        }

        if (lieu.isEmpty()) {
            showError(lieuField, lieuError, "Le lieu est requis.");
            isValid = false;
        }

        if (adresse.isEmpty()) {
            showError(adresseField, adresseError, "L'adresse est requise.");
            isValid = false;
        }

        if (telephone.isEmpty()) {
            showError(telephoneField, telephoneError, "Le téléphone est requis.");
            isValid = false;
        } else if (!telephone.matches("\\d+")) {
            showError(telephoneField, telephoneError, "Doit contenir uniquement des chiffres.");
            isValid = false;
        }

        if (selectedService == null) {
            serviceComboBox.setStyle("-fx-border-color: red;");
            serviceError.setText("Veuillez sélectionner un service.");
            isValid = false;
        }

        if (startDate == null) {
            showError(null, startDateError, "La date de début est requise.");
            isValid = false;
        }

        if (endDate == null) {
            showError(null, endDateError, "La date de fin est requise.");
            isValid = false;
        }

        try {
            startTime = LocalTime.parse(startHourField.getText());
        } catch (Exception e) {
            showError(startHourField, startHourError, "Heure de début invalide (HH:mm).");
            isValid = false;
        }

        try {
            endTime = LocalTime.parse(endHourField.getText());
        } catch (Exception e) {
            showError(endHourField, endHourError, "Heure de fin invalide (HH:mm).");
            isValid = false;
        }

        if (isValid && startDate != null && endDate != null && startTime != null && endTime != null) {
            LocalDateTime debut = LocalDateTime.of(startDate, startTime);
            LocalDateTime fin = LocalDateTime.of(endDate, endTime);
            if (!fin.isAfter(debut)) {
                showError(endDatePicker, endDateError, "Date/heure fin doit être > début.");
                showError(endHourField, endHourError, "");
                isValid = false;
            }
        }

        if (!isValid) return;

        // 🧩 Ajout ou modification
        Timestamp startTs = Timestamp.valueOf(LocalDateTime.of(startDate, startTime));
        Timestamp endTs = Timestamp.valueOf(LocalDateTime.of(endDate, endTime));

        if (selectedRendezVous == null) {
            RendezVous rv = new RendezVous(
                    selectedService.getId(), nom, titre, lieu, adresse, startTs, endTs, telephone
            );
            rendezVousService.add(rv);
            showAlert("✅ Rendez-vous ajouté avec succès !");
        } else {
            selectedRendezVous.setNomClient(nom);
            selectedRendezVous.setTitle(titre);
            selectedRendezVous.setLieu(lieu);
            selectedRendezVous.setAdresse(adresse);
            selectedRendezVous.setTelephone(telephone);
            selectedRendezVous.setStart(startTs);
            selectedRendezVous.setEnd(endTs);
            selectedRendezVous.setService(selectedService);

            rendezVousService.update(selectedRendezVous);
            showAlert("✏️ Rendez-vous modifié avec succès !");
            selectedRendezVous = null; // reset après modif
            ajouterButton.setText("Ajouter");
        }

        clearForm();
    }

    public void loadRendezVousForEdit(RendezVous rv) {
        selectedRendezVous = rv;
        nomClientField.setText(rv.getNomClient());
        titleField.setText(rv.getTitle());
        lieuField.setText(rv.getLieu());
        adresseField.setText(rv.getAdresse());
        telephoneField.setText(rv.getTelephone());
        startDatePicker.setValue(rv.getStart().toLocalDateTime().toLocalDate());
        endDatePicker.setValue(rv.getEnd().toLocalDateTime().toLocalDate());
        startHourField.setText(rv.getStart().toLocalDateTime().toLocalTime().toString());
        endHourField.setText(rv.getEnd().toLocalDateTime().toLocalTime().toString());

        // Retrouver le bon service depuis la liste
        for (Service s : serviceComboBox.getItems()) {
            if (s.getId() == rv.getServicesId()) {
                serviceComboBox.setValue(s);
                break;
            }
        }

        ajouterButton.setText("Modifier");
    }

    private void showError(Control field, Label errorLabel, String message) {
        if (field != null) field.setStyle("-fx-border-color: red;");
        errorLabel.setText(message);
    }

    private void resetFieldStyles() {
        TextField[] fields = { nomClientField, titleField, lieuField, adresseField, telephoneField, startHourField, endHourField };
        for (TextField field : fields) field.setStyle(null);
        serviceComboBox.setStyle(null);
        startDatePicker.setStyle(null);
        endDatePicker.setStyle(null);

        nomError.setText(""); titleError.setText(""); lieuError.setText(""); adresseError.setText("");
        telephoneError.setText(""); serviceError.setText(""); startDateError.setText("");
        endDateError.setText(""); startHourError.setText(""); endHourError.setText("");
    }

    private void clearForm() {
        nomClientField.clear(); titleField.clear(); lieuField.clear(); adresseField.clear();
        telephoneField.clear(); startHourField.clear(); endHourField.clear();
        startDatePicker.setValue(null); endDatePicker.setValue(null);
        serviceComboBox.getSelectionModel().clearSelection();
        ajouterButton.setText("Ajouter");
        resetFieldStyles();
    }

    private void showAlert(String message) {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setContentText(message);
        alert.setHeaderText(null);
        alert.showAndWait();
    }

    public void prefillForm(RendezVous rv) {
        nomClientField.setText(rv.getNomClient());
        titleField.setText(rv.getTitle());
        lieuField.setText(rv.getLieu());
        adresseField.setText(rv.getAdresse());
        telephoneField.setText(rv.getTelephone());

        // Dates & heures
        LocalDateTime start = rv.getStart().toLocalDateTime();
        LocalDateTime end = rv.getEnd().toLocalDateTime();
        startDatePicker.setValue(start.toLocalDate());
        startHourField.setText(start.toLocalTime().toString());
        endDatePicker.setValue(end.toLocalDate());
        endHourField.setText(end.toLocalTime().toString());

        // Sélection du service dans la ComboBox
        for (Service s : serviceComboBox.getItems()) {
            if (s.getId() == rv.getServicesId()) {
                serviceComboBox.setValue(s);
                break;
            }
        }
    }

}
