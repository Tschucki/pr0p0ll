<script>
import FaqElement from './FaqElement.vue';

export default {
  name: 'FAQ',
  components: { FaqElement },
};
</script>

<template>
  <section
    id="faq"
    class="grid scroll-mt-10 gap-x-16 gap-y-8 lg:grid-cols-[1fr_2fr]">
    <h2 class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl">
      Häufige Fragen
    </h2>
    <div>
      <FaqElement question="Was brauche ich, um mitzumachen?">
        Nur deinen pr0gramm-Account. Du meldest dich direkt über pr0gramm an und
        brauchst kein eigenes Konto oder Passwort bei pr0p0ll.
      </FaqElement>
      <FaqElement question="Sind meine Antworten anonym?">
        Deine Antworten werden ohne deinen Account gespeichert, nur mit Alter,
        Geschlecht, Nationalität und Region für die Auswertung. Einzige Ausnahme
        sind Freitext-Antworten: Die sind mit deinem Account verknüpft, damit
        Spam und Beleidigungen moderiert werden können. Einsehen kann das nur
        der Admin, und deine übrigen Antworten sind davon getrennt.
      </FaqElement>
      <FaqElement question="Warum fragt ihr nach Alter, Geschlecht und Region?">
        Umfragen können auf eine Zielgruppe begrenzt werden. Ohne diese Angaben
        kannst du an solchen Umfragen nicht teilnehmen, an allen anderen schon.
        Ändern kannst du sie alle zwei Monate.
      </FaqElement>
      <FaqElement question="Wann sehe ich die Ergebnisse?">
        Sobald die Umfrage beendet und der Beitrag dazu auf pr0gramm
        veröffentlicht ist. Gibt es keinen Beitrag, sind die Ergebnisse zwei
        Wochen nach dem Ende auf pr0p0ll sichtbar.
      </FaqElement>
      <FaqElement question="Wird meine Umfrage sofort veröffentlicht?">
        Nein, das Team schaut kurz drüber. Wird sie abgelehnt, bekommst du eine
        Begründung, kannst sie überarbeiten und erneut einreichen.
      </FaqElement>
    </div>
  </section>
</template>
