package controller;

import entite.Service;
import entite.Rating;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.HBox;
import javafx.stage.Modality;
import javafx.stage.Stage;
import service.RatingService;
import service.ServiceService;
import component.StarRating;

import java.io.File;

public class CardController {

    @FXML
    private ImageView serviceImage;

    @FXML
    private Label serviceName;

    @FXML
    private Label servicePrice;

    @FXML
    private Button detailsButton;

    @FXML
    private Button bookButton;

    @FXML
    private HBox ratingBox;

    private final RatingService ratingService = new RatingService();
    private final ServiceService serviceService = new ServiceService();
    private Service currentService;

    public void setData(Service service) {
        this.currentService = service;

        // Affichage du nom
        serviceName.setText(service.getNom() != null ? service.getNom() : "Nom non défini");

        // Prix
        int prix = service.getPrix() > 0 ? service.getPrix() : 100;
        servicePrice.setText(prix + " TND");

        // Chargement image
        String imagePath = service.getImage();
        if (imagePath == null || imagePath.isEmpty()) {
            loadDefaultImage();
        } else {
            try {
                File imageFile = new File(imagePath);
                if (imageFile.exists()) {
                    Image image = new Image(imageFile.toURI().toString());
                    serviceImage.setImage(image);
                } else {
                    loadDefaultImage();
                }
            } catch (Exception e) {
                loadDefaultImage();
            }
        }

        // Étoiles
        float avgRating = service.getRating();
        StarRating starRating = new StarRating(avgRating, true);
        starRating.setOnRatingSelected(note -> {
            ratingService.addRating(new Rating(service.getId(), note));
            float newAvg = ratingService.calculateAverageRating(service.getId());
            service.setRating(newAvg);
            serviceService.updateRating(service.getId(), newAvg);
            starRating.setRating(newAvg);
        });

        ratingBox.getChildren().clear();
        ratingBox.getChildren().add(starRating);
    }

    @FXML
    private void onDetailsClicked() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/serviceDetails.fxml"));
            Parent root = loader.load();
            ServiceDetailsController controller = loader.getController();
            controller.setService(currentService);

            Stage stage = new Stage();
            stage.setTitle("Détails du Service");
            stage.initModality(Modality.APPLICATION_MODAL);
            stage.setScene(new Scene(root));
            stage.show();
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void onReserveClicked() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml"));
            Parent root = loader.load();
            Stage stage = new Stage();
            stage.setTitle("Réserver un Rendez-vous");
            stage.initModality(Modality.APPLICATION_MODAL);
            stage.setScene(new Scene(root));
            stage.show();
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    private void loadDefaultImage() {
        try {
            Image defaultImg = new Image(getClass().getResource("/default.png").toExternalForm());
            serviceImage.setImage(defaultImg);
        } catch (Exception e) {
            System.err.println("❌ Image par défaut non trouvée !");
        }
    }
}
