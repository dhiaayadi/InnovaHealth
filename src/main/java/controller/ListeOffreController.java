package controller;

import entite.Offre;
import service.OffreService;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.geometry.Pos;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.*;
import javafx.stage.Modality;
import javafx.stage.Stage;
import java.io.File;
import java.io.IOException;
import java.util.HashMap;
import java.util.Map;

public class ListeOffreController {

    // Constantes de style
    private static final String PRIMARY_COLOR = "#1e3a8a"; // Dark blue
    private static final String SECONDARY_COLOR = "#ef4444"; // Red
    private static final String TEXT_COLOR = "#4b5563"; // Gray
    private static final String CARD_BACKGROUND = "#ffffff";
    private static final int CARD_WIDTH = 350;
    private static final int IMAGE_HEIGHT = 180;
    private static final int OFFERS_PER_ROW = 3;

    @FXML private ScrollPane scrollPane;
    @FXML private GridPane offersGrid;
    @FXML private HBox navBar;
    @FXML private Button userButton;
    @FXML private Button cartButton;
    @FXML private Button checkoutButton;
    @FXML private Label cartBadge;
    @FXML private VBox userMenu;
    @FXML private Button editProfileButton;
    @FXML private Button logoutButton;

    private final OffreService offreService = new OffreService();
    private int cartItemCount = 0;
    private final Map<Offre, Integer> cartItems = new HashMap<>(); // Track offers and their quantities

    @FXML
    public void initialize() {
        configureStyles();
        setupScrollPane();
        setupCartButton();
        loadOffers();
        userMenu.setVisible(false);
        updateCartBadge();
    }

    private void configureStyles() {
        navBar.getStyleClass().add("nav-bar-container");
        for (javafx.scene.Node node : navBar.getChildren()) {
            if (node instanceof Button && !node.equals(userButton)) {
                Button btn = (Button) node;
                btn.getStyleClass().add("nav-button");
                if (btn.getText().equals("Offres")) {
                    btn.getStyleClass().add("active-nav");
                }
            }
        }
    }

    private void setupCartButton() {
        Tooltip tooltip = new Tooltip("Voir votre panier");
        Tooltip.install(cartButton, tooltip);
    }

    private void setupScrollPane() {
        scrollPane.setFitToWidth(true);
        scrollPane.setHbarPolicy(ScrollPane.ScrollBarPolicy.NEVER);
        scrollPane.getStyleClass().add("scroll-pane");

        offersGrid.setHgap(20);
        offersGrid.setVgap(30);
        offersGrid.setAlignment(Pos.CENTER); // Center the GridPane content
        offersGrid.setStyle("-fx-padding: 20;");
    }

    private void loadOffers() {
        java.util.List<Offre> allOffers = offreService.readAllWithSponsor();
        if (allOffers == null || allOffers.isEmpty()) {
            showNoOffersMessage();
            return;
        }
        displayOffersInGrid(allOffers);
    }

    private void showNoOffersMessage() {
        Label message = new Label("Aucune offre disponible pour le moment");
        message.setStyle("-fx-text-fill: " + PRIMARY_COLOR + "; -fx-font-size: 16px; -fx-font-weight: bold;");
        offersGrid.add(message, 0, 0);
    }

    private void displayOffersInGrid(java.util.List<Offre> offers) {
        int row = 0;
        int col = 0;
        for (Offre offer : offers) {
            VBox card = createOfferCard(offer);
            GridPane.setHalignment(card, javafx.geometry.HPos.CENTER); // Center each card horizontally
            offersGrid.add(card, col, row);
            col = (col + 1) % OFFERS_PER_ROW;
            if (col == 0) row++;
        }

        // Adjust GridPane width based on the number of columns
        int numCols = Math.min(offers.size(), OFFERS_PER_ROW);
        offersGrid.setPrefWidth(numCols * (CARD_WIDTH + offersGrid.getHgap()));
    }

    private VBox createOfferCard(Offre offer) {
        VBox card = new VBox(10);
        card.setAlignment(Pos.TOP_CENTER);
        card.getStyleClass().add("offer-card");
        card.setPrefWidth(CARD_WIDTH);
        card.setMaxWidth(CARD_WIDTH);

        ImageView offerImage = createImageView(offer);
        Label titleLabel = createTitleLabel(offer);
        VBox detailsBox = createDetailsBox(offer);
        Button detailsButton = createDetailsButton(offer);

        card.getChildren().addAll(offerImage, titleLabel, detailsBox, detailsButton);
        return card;
    }

    private ImageView createImageView(Offre offer) {
        ImageView imageView = new ImageView();
        imageView.setFitWidth(CARD_WIDTH - 30);
        imageView.setFitHeight(IMAGE_HEIGHT);
        imageView.setPreserveRatio(false);
        imageView.getStyleClass().add("offer-image");
        loadOfferImage(offer, imageView);
        return imageView;
    }

    private Label createTitleLabel(Offre offer) {
        Label label = new Label(offer.getTitre() != null ? offer.getTitre().toUpperCase() : "N/A");
        label.getStyleClass().add("offer-title");
        label.setWrapText(true);
        label.setMaxWidth(CARD_WIDTH - 30);
        return label;
    }

    private VBox createDetailsBox(Offre offer) {
        VBox detailsBox = new VBox(8);
        detailsBox.setAlignment(Pos.TOP_LEFT);

        addDetailRow(detailsBox, "Date de début:", offer.getDateDebut());
        addDetailRow(detailsBox, "Date de fin:", offer.getDateFin());
        String discountedPrice = calculateDiscountedPrice(offer);
        addDetailRow(detailsBox, "Prix:", offer.getPrix() >= 0 ? offer.getPrix() + " TND" : "N/A");
        addDetailRow(detailsBox, "Remise:", offer.getRemise() >= 0 ? offer.getRemise() + "%" : "N/A");
        addDetailRow(detailsBox, "Prix remisé:", discountedPrice);
        addDetailRow(detailsBox, "Sponsor:", offer.getSponsorNom());

        return detailsBox;
    }

    private double getDiscountedPriceValue(Offre offer) {
        if (offer.getPrix() >= 0 && offer.getRemise() >= 0) {
            double discount = offer.getPrix() * (offer.getRemise() / 100.0);
            return offer.getPrix() - discount;
        }
        return 0.0; // Return 0 if price or discount is invalid
    }

    private String calculateDiscountedPrice(Offre offer) {
        if (offer.getPrix() >= 0 && offer.getRemise() >= 0) {
            double discount = offer.getPrix() * (offer.getRemise() / 100.0);
            double discountedPrice = offer.getPrix() - discount;
            return String.format("%.2f TND", discountedPrice);
        }
        return "N/A";
    }

    private Button createDetailsButton(Offre offer) {
        Button button = new Button();
        button.getStyleClass().add("details-button");
        button.setOnAction(e -> {
            cartItemCount++;
            cartItems.put(offer, cartItems.getOrDefault(offer, 0) + 1); // Increment quantity
            updateCartBadge();
            System.out.println("Offre ajoutée au panier: " + offer.getTitre() + " (Quantité: " + cartItems.get(offer) + ")");
        });

        Label plusIcon = new Label("+");
        plusIcon.setStyle("-fx-font-size: 20px; -fx-text-fill: white;");
        button.setGraphic(plusIcon);

        return button;
    }

    private void addDetailRow(VBox container, String label, Object value) {
        HBox row = new HBox(5);
        row.setAlignment(Pos.CENTER_LEFT);

        Label nameLabel = new Label(label);
        nameLabel.getStyleClass().add("detail-label");

        Label valueLabel = new Label(value != null ? value.toString() : "N/A");
        valueLabel.getStyleClass().add("detail-value");

        row.getChildren().addAll(nameLabel, valueLabel);
        container.getChildren().add(row);
    }

    private void loadOfferImage(Offre offer, ImageView imageView) {
        try {
            if (offer.getImage() != null && !offer.getImage().isEmpty()) {
                File file = new File(offer.getImage());
                if (file.exists()) {
                    imageView.setImage(new Image(file.toURI().toString()));
                    return;
                }
            }
            setPlaceholderImage(imageView);
        } catch (Exception e) {
            setPlaceholderImage(imageView);
        }
    }

    private void setPlaceholderImage(ImageView imageView) {
        try {
            Image placeholder = new Image(getClass().getResourceAsStream("/images/placeholder.png"));
            imageView.setImage(placeholder);
        } catch (Exception e) {
            imageView.setStyle("-fx-background-color: #e0e0e0; -fx-background-radius: 10;");
        }
    }

    private void updateCartBadge() {
        if (cartBadge != null) {
            cartBadge.setText(String.valueOf(cartItemCount));
        }
    }

    @FXML
    private void handleUserButtonAction() {
        userMenu.setVisible(!userMenu.isVisible());
    }

    @FXML
    private void handleCartButtonAction() {
        System.out.println("Panier cliqué");
    }

    @FXML
    private void handleCheckoutButtonAction() {
        showCheckoutDialog();
    }

    private void updateDialogContent(VBox itemsList, Label totalItemsLabel, Label totalPriceLabel) {
        // Clear current items
        itemsList.getChildren().clear();

        // Add header row for cart items
        HBox headerRow = new HBox(10);
        headerRow.getStyleClass().add("checkout-item-header");
        headerRow.setAlignment(Pos.CENTER_LEFT);

        Label headerTitle = new Label("Offre");
        headerTitle.getStyleClass().add("checkout-header-label");
        headerTitle.setPrefWidth(150);

        Label headerQuantity = new Label("Quantité");
        headerQuantity.getStyleClass().add("checkout-header-label");
        headerQuantity.setPrefWidth(80);

        Label headerPrice = new Label("Prix");
        headerPrice.getStyleClass().add("checkout-header-label");
        headerPrice.setPrefWidth(100);

        Label headerAction = new Label("Action");
        headerAction.getStyleClass().add("checkout-header-label");
        headerAction.setPrefWidth(60);

        headerRow.getChildren().addAll(headerTitle, headerQuantity, headerPrice, headerAction);
        itemsList.getChildren().add(headerRow);

        // Update cart items
        if (cartItems.isEmpty()) {
            Label emptyLabel = new Label("Votre panier est vide.");
            emptyLabel.getStyleClass().add("checkout-empty-label");
            itemsList.getChildren().add(emptyLabel);
        } else {
            int index = 0;
            for (Map.Entry<Offre, Integer> entry : cartItems.entrySet()) {
                Offre offer = entry.getKey();
                int quantity = entry.getValue();
                HBox itemRow = new HBox(10);
                itemRow.setAlignment(Pos.CENTER_LEFT);
                itemRow.getStyleClass().add("checkout-item-row");
                if (index % 2 == 0) {
                    itemRow.getStyleClass().add("checkout-item-row-even");
                }

                Label titleLabel = new Label(offer.getTitre());
                titleLabel.getStyleClass().add("checkout-item-title");
                titleLabel.setPrefWidth(150);
                titleLabel.setWrapText(true);

                Label quantityLabel = new Label("x" + quantity);
                quantityLabel.getStyleClass().add("checkout-item-quantity");
                quantityLabel.setPrefWidth(80);

                Label priceLabel = new Label(calculateDiscountedPrice(offer));
                priceLabel.getStyleClass().add("checkout-item-price");
                priceLabel.setPrefWidth(100);

                // Decrease Button
                Button decreaseButton = new Button();
                decreaseButton.getStyleClass().add("checkout-decrease-button");
                Label decreaseIcon = new Label("\uf068"); // FontAwesome minus icon
                decreaseIcon.getStyleClass().add("checkout-button-icon");
                decreaseButton.setGraphic(decreaseIcon);
                decreaseButton.setOnAction(e -> {
                    int currentQuantity = cartItems.get(offer);
                    if (currentQuantity > 1) {
                        cartItems.put(offer, currentQuantity - 1);
                    } else {
                        cartItems.remove(offer);
                    }
                    cartItemCount--;
                    updateCartBadge();
                    updateDialogContent(itemsList, totalItemsLabel, totalPriceLabel); // Update content
                });

                itemRow.getChildren().addAll(titleLabel, quantityLabel, priceLabel, decreaseButton);
                itemsList.getChildren().add(itemRow);
                index++;
            }
        }

        // Update total items
        totalItemsLabel.setText("Total des articles: " + cartItemCount);

        // Update total price
        double totalPrice = 0.0;
        for (Map.Entry<Offre, Integer> entry : cartItems.entrySet()) {
            Offre offer = entry.getKey();
            int quantity = entry.getValue();
            double price = getDiscountedPriceValue(offer);
            totalPrice += price * quantity;
        }
        totalPriceLabel.setText("Prix total des offres: " + String.format("%.2f TND", totalPrice));
    }

    private void showCheckoutDialog() {
        Dialog<Void> dialog = new Dialog<>();
        dialog.initModality(Modality.APPLICATION_MODAL);
        dialog.setTitle("Votre Panier");

        DialogPane dialogPane = new DialogPane();
        dialogPane.getStyleClass().add("checkout-dynamic-dialog");

        // Main content container
        VBox content = new VBox(20);
        content.setAlignment(Pos.CENTER);
        content.setStyle("-fx-padding: 20;");

        // Header
        Label headerLabel = new Label("Résumé de votre panier");
        headerLabel.getStyleClass().add("checkout-header");

        // Cart Items List
        ScrollPane itemsScroll = new ScrollPane();
        itemsScroll.setFitToWidth(true);
        itemsScroll.setPrefHeight(200);
        itemsScroll.getStyleClass().add("checkout-items-scroll");

        VBox itemsList = new VBox(5); // Reduced spacing between rows
        itemsScroll.setContent(itemsList);

        // Total Items Label
        Label totalItemsLabel = new Label();
        totalItemsLabel.getStyleClass().add("checkout-total-label");

        // Total Price Label
        Label totalPriceLabel = new Label();
        totalPriceLabel.getStyleClass().add("checkout-total-price");

        // Buttons
        HBox buttonBox = new HBox(15);
        buttonBox.setAlignment(Pos.CENTER);

        Button clearButton = new Button("Vider le panier");
        clearButton.getStyleClass().add("checkout-clear-button");
        Label clearIcon = new Label("\uf2ed"); // FontAwesome trash icon
        clearIcon.getStyleClass().add("checkout-button-icon");
        clearButton.setGraphic(clearIcon);
        clearButton.setOnAction(e -> {
            cartItems.clear();
            cartItemCount = 0;
            updateCartBadge();
            updateDialogContent(itemsList, totalItemsLabel, totalPriceLabel); // Update content
        });

        Button proceedButton = new Button("Passer à la caisse");
        proceedButton.getStyleClass().add("checkout-proceed-button");
        Label proceedIcon = new Label("\uf058"); // FontAwesome check-circle icon
        proceedIcon.getStyleClass().add("checkout-button-icon");
        proceedButton.setGraphic(proceedIcon);
        proceedButton.setOnAction(e -> {
            if (cartItems.isEmpty()) {
                // Show error message if cart is empty
                Alert alert = new Alert(Alert.AlertType.ERROR);
                alert.setTitle("Erreur");
                alert.setHeaderText(null);
                alert.setContentText("Votre panier est vide. Veuillez ajouter des offres avant de passer à la caisse.");
                alert.showAndWait();
            } else {
                try {
                    // Load the Commande.fxml
                    FXMLLoader loader = new FXMLLoader(getClass().getResource("/Commande.fxml"));
                    Parent root = loader.load();

                    // Get the CommandeController and pass the cart items
                    CommandeController commandeController = loader.getController();
                    commandeController.setCartItems(cartItems);

                    // Create a new stage for the Commande page
                    Stage stage = new Stage();
                    stage.setTitle("Commande");
                    stage.setScene(new Scene(root, 600, 400));
                    stage.initModality(Modality.APPLICATION_MODAL);
                    stage.show();

                    // Close the checkout dialog
                    dialog.close();
                } catch (IOException ex) {
                    ex.printStackTrace();
                    Alert alert = new Alert(Alert.AlertType.ERROR);
                    alert.setTitle("Erreur");
                    alert.setHeaderText(null);
                    alert.setContentText("Erreur lors du chargement de la page de commande.");
                    alert.showAndWait();
                }
            }
        });

        buttonBox.getChildren().addAll(clearButton, proceedButton);

        // Add all components to the content
        content.getChildren().addAll(headerLabel, itemsScroll, totalItemsLabel, totalPriceLabel, buttonBox);
        dialogPane.setContent(content);

        // Initial content update
        updateDialogContent(itemsList, totalItemsLabel, totalPriceLabel);

        ButtonType closeButtonType = new ButtonType("Fermer", ButtonBar.ButtonData.CANCEL_CLOSE);
        dialogPane.getButtonTypes().add(closeButtonType);

        dialog.setDialogPane(dialogPane);
        dialog.showAndWait();
    }

    @FXML
    private void handleEditProfileAction() {
        System.out.println("Modifier profil cliqué");
    }

    @FXML
    private void handleLogoutAction() {
        System.out.println("Déconnexion cliquée");
    }
}