package soal1;

// Superclass
public class Hewan {
    protected String jenis;   // contoh: "hewan berkaki dua"
    protected String contoh;  // contoh: "kangguru, ayam, bebek, dll"

    public Hewan(String jenis, String contoh) {
        this.jenis = jenis;
        this.contoh = contoh;
    }

    public String getJenis() {
        return jenis;
    }

    public String getContoh() {
        return contoh;
    }
}
