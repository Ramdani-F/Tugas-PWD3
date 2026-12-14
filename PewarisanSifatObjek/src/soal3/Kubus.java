package soal3;

public class Kubus {
    // private: hanya bisa diakses di dalam class ini
    private double sisi;

    // public: bisa diakses dari mana saja
    public void setSisi(double sisi) {
        this.sisi = sisi;
    }

    public double getSisi() {
        return sisi;
    }

    public double hitungVolume() {
        return sisi * sisi * sisi;
    }
}
