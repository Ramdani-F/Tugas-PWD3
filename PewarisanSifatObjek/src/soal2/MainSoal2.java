package soal2;

import java.util.Scanner;

public class MainSoal2 {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);

        System.out.print("Masukkan alas   : ");
        double alas = input.nextDouble();
        System.out.print("Masukkan tinggi : ");
        double tinggi = input.nextDouble();

        LuasSegitiga segitiga = new LuasSegitiga(alas, tinggi);
        System.out.println("Luas segitiga   : " + segitiga.hitungLuas());
    }
}
