package soal3;

import java.util.Scanner;

public class MainSoal3 {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);
        Kubus kubus = new Kubus();

        System.out.print("Masukkan panjang sisi kubus: ");
        kubus.setSisi(input.nextDouble());

        System.out.println("Sisi   : " + kubus.getSisi());
        System.out.println("Volume : " + kubus.hitungVolume());
    }
}
