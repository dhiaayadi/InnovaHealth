package entite;

import javafx.beans.property.*;

public class Utilisateur {
    private final IntegerProperty id;
    private final StringProperty nom;
    private final StringProperty prenom;
    private final IntegerProperty age;
    private final StringProperty type;
    private final StringProperty numeroTelephone;
    private final StringProperty email;
    private final StringProperty motDePasse;
    private boolean verified;
    private String verificationCode;

    // Constructeurs
    public Utilisateur() {
        this.id = new SimpleIntegerProperty();
        this.nom = new SimpleStringProperty();
        this.prenom = new SimpleStringProperty();
        this.age = new SimpleIntegerProperty();
        this.type = new SimpleStringProperty();
        this.numeroTelephone = new SimpleStringProperty();
        this.email = new SimpleStringProperty();
        this.motDePasse = new SimpleStringProperty();
    }

    public Utilisateur(int id, String nom, String prenom, int age, String type, String numeroTelephone, String email, String motDePasse) {
        this.id = new SimpleIntegerProperty(id);
        this.nom = new SimpleStringProperty(nom);
        this.prenom = new SimpleStringProperty(prenom);
        this.age = new SimpleIntegerProperty(age);
        this.type = new SimpleStringProperty(type);
        this.numeroTelephone = new SimpleStringProperty(numeroTelephone);
        this.email = new SimpleStringProperty(email);
        this.motDePasse = new SimpleStringProperty(motDePasse);
    }

    // Getters & Setters pour les propriétés JavaFX
    public IntegerProperty idProperty() { return id; }
    public StringProperty nomProperty() { return nom; }
    public StringProperty prenomProperty() { return prenom; }
    public IntegerProperty ageProperty() { return age; }
    public StringProperty typeProperty() { return type; }
    public StringProperty numeroTelephoneProperty() { return numeroTelephone; }
    public StringProperty emailProperty() { return email; }
    public StringProperty motDePasseProperty() { return motDePasse; }

    // Getters & Setters classiques
    public int getId() { return id.get(); }
    public void setId(int id) { this.id.set(id); }

    public String getNom() { return nom.get(); }
    public void setNom(String nom) { this.nom.set(nom); }

    public String getPrenom() { return prenom.get(); }
    public void setPrenom(String prenom) { this.prenom.set(prenom); }

    public int getAge() { return age.get(); }
    public void setAge(int age) { this.age.set(age); }

    public String getType() { return type.get(); }
    public void setType(String type) { this.type.set(type); }

    public String getNumeroTelephone() { return numeroTelephone.get(); }
    public void setNumeroTelephone(String numeroTelephone) { this.numeroTelephone.set(numeroTelephone); }

    public String getEmail() { return email.get(); }
    public void setEmail(String email) { this.email.set(email); }

    public String getMotDePasse() { return motDePasse.get(); }
    public void setMotDePasse(String motDePasse) { this.motDePasse.set(motDePasse); }
    public boolean isVerified() {
        return verified;
    }

    public void setVerified(boolean verified) {
        this.verified = verified;
    }
    public String getVerificationCode() {
        return verificationCode;
    }

    public void setVerificationCode(String verificationCode) {
        this.verificationCode = verificationCode;
    }
}