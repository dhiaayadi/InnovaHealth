package entite;

import javafx.beans.property.*;
import java.time.LocalDateTime;

public class commande {
    private final IntegerProperty id = new SimpleIntegerProperty();
    private final StringProperty nom = new SimpleStringProperty();
    private final StringProperty prenom = new SimpleStringProperty();
    private final DoubleProperty montantTotal = new SimpleDoubleProperty();
    private final StringProperty adresseMail = new SimpleStringProperty();
    private final StringProperty remarques = new SimpleStringProperty();
    private final ObjectProperty<LocalDateTime> createdAt = new SimpleObjectProperty<>();
    private final DoubleProperty latitude = new SimpleDoubleProperty();
    private final DoubleProperty longitude = new SimpleDoubleProperty();
    private final StringProperty adresseComplete = new SimpleStringProperty();
    private final StringProperty qrCodePath = new SimpleStringProperty();

    // Default constructor
    public commande() {
    }

    // Parameterized constructor
    public commande(int id, String nom, String prenom, double montantTotal, String adresseMail, String remarques,
                    LocalDateTime createdAt, double latitude, double longitude, String adresseComplete, String qrCodePath) {
        this.id.set(id);
        this.nom.set(nom);
        this.prenom.set(prenom);
        this.montantTotal.set(montantTotal);
        this.adresseMail.set(adresseMail);
        this.remarques.set(remarques);
        this.createdAt.set(createdAt);
        this.latitude.set(latitude);
        this.longitude.set(longitude);
        this.adresseComplete.set(adresseComplete);
        this.qrCodePath.set(qrCodePath);
    }

    // JavaFX property getters
    public IntegerProperty idProperty() {
        return id;
    }

    public StringProperty nomProperty() {
        return nom;
    }

    public StringProperty prenomProperty() {
        return prenom;
    }

    public DoubleProperty montantTotalProperty() {
        return montantTotal;
    }

    public StringProperty adresseMailProperty() {
        return adresseMail;
    }

    public StringProperty remarquesProperty() {
        return remarques;
    }

    public ObjectProperty<LocalDateTime> createdAtProperty() {
        return createdAt;
    }

    public DoubleProperty latitudeProperty() {
        return latitude;
    }

    public DoubleProperty longitudeProperty() {
        return longitude;
    }

    public StringProperty adresseCompleteProperty() {
        return adresseComplete;
    }

    public StringProperty qrCodePathProperty() {
        return qrCodePath;
    }

    // Standard getters and setters
    public int getId() {
        return id.get();
    }

    public void setId(int id) {
        this.id.set(id);
    }

    public String getNom() {
        return nom.get();
    }

    public void setNom(String nom) {
        this.nom.set(nom);
    }

    public String getPrenom() {
        return prenom.get();
    }

    public void setPrenom(String prenom) {
        this.prenom.set(prenom);
    }

    public double getMontantTotal() {
        return montantTotal.get();
    }

    public void setMontantTotal(double montantTotal) {
        this.montantTotal.set(montantTotal);
    }

    public String getAdresseMail() {
        return adresseMail.get();
    }

    public void setAdresseMail(String adresseMail) {
        this.adresseMail.set(adresseMail);
    }

    public String getRemarques() {
        return remarques.get();
    }

    public void setRemarques(String remarques) {
        this.remarques.set(remarques);
    }

    public LocalDateTime getCreatedAt() {
        return createdAt.get();
    }

    public void setCreatedAt(LocalDateTime createdAt) {
        this.createdAt.set(createdAt);
    }

    public double getLatitude() {
        return latitude.get();
    }

    public void setLatitude(double latitude) {
        this.latitude.set(latitude);
    }

    public double getLongitude() {
        return longitude.get();
    }

    public void setLongitude(double longitude) {
        this.longitude.set(longitude);
    }

    public String getAdresseComplete() {
        return adresseComplete.get();
    }

    public void setAdresseComplete(String adresseComplete) {
        this.adresseComplete.set(adresseComplete);
    }

    public String getQrCodePath() {
        return qrCodePath.get();
    }

    public void setQrCodePath(String qrCodePath) {
        this.qrCodePath.set(qrCodePath);
    }
}