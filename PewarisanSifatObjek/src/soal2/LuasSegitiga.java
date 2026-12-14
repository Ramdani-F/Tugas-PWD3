package soal2;

public class LuasSegitiga extends Segitiga {

    public LuasSegitiga(double alas, double tinggi) {
        super(alas, tinggi);
    }

    public double hitungLuas() {
        // alas dan tinggi (protected) diakses langsung dari subclass
        return 0.5 * alas * tinggi;
    }
}
