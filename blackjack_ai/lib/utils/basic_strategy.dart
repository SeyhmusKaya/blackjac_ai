/// Returns ONLY: BEKLE / KART ÇEK / ALGILANMADI
String calculateBasicStrategy(int player, int dealer, {bool isPlayerSoft = false}) {
  if (player < 1 || dealer < 1) return "ALGILANMADI";
  if (player > 21 || dealer > 21) return "ALGILANMADI";

  if (player >= 21) return "BEKLE";

  if (isPlayerSoft) {
    if (player >= 19) return "BEKLE";
    if (player == 18) {
      if (dealer == 2 || dealer == 7 || dealer == 8) return "BEKLE";
      return "KART ÇEK";
    }
    return "KART ÇEK";
  }

  if (player >= 17) return "BEKLE";
  if (player <= 11) return "KART ÇEK";

  if (player == 12) {
    if (dealer >= 4 && dealer <= 6) return "BEKLE";
    return "KART ÇEK";
  }

  if (player >= 13 && player <= 16) {
    if (dealer >= 2 && dealer <= 6) return "BEKLE";
    return "KART ÇEK";
  }

  return "KART ÇEK";
}
