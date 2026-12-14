package soal6;

public class Games extends Produk {
    private int waktuMain;   // dalam jam

    public Games(int waktuMain, String judul, String penulis) {
        super(judul, penulis);
        this.waktuMain = waktuMain;
    }

    public void getInfoProduk() {
        System.out.println("Judul      : " + judul);
        System.out.println("Penulis    : " + penulis);
        System.out.println("Waktu main : " + waktuMain + " jam");
    }
}
