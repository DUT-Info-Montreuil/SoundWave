
const bouton_jouer = document.getElementById('playbutton')

const span_progession = document.getElementById('progression')
const span_max_duration = document.getElementById('max-duration')
const progress_fill = document.getElementById('progress-fill')

const player = document.getElementById('player')

const span_volume = document.getElementById('volume')
const volume_fill = document.getElementById('volume-fill')

let ecouteComptee = false

let requeteEnCours = false

let lectureDemandee = false

const nombre_ecoutes = document.getElementById('nombre-ecoutes')

if (player !== null) {

    player.ontimeupdate = (() => {

        span_progession.textContent =
            minutes_secondes(player.currentTime)

        if (Number.isFinite(player.duration) && player.duration > 0) {

            progress_fill.style.width =
                (player.currentTime / player.duration) * 100 + "%"
        }
    })

    player.onvolumechange = (() => {

        span_volume.textContent =
            Math.floor(player.volume * 100) + "%"

        volume_fill.style.width =
            player.volume * 100 + "%"
    })

    player.volume = 0.2

    player.onloadedmetadata = (() => {

        span_max_duration.textContent =
            minutes_secondes(player.duration)
    })

    player.onplaying = (() => {

        bouton_jouer.textContent = '⏸'

        if (lectureDemandee) {

            enregistrerEcoute()
        }
    })

    player.onpause = (() => {

        bouton_jouer.textContent = '▶'
    })

    player.onended = (() => {

        ecouteComptee = false
        lectureDemandee = false

        bouton_jouer.textContent = '▶'
    })
}

function minutes_secondes(temps) {

    if (!Number.isFinite(temps)) {
        return "0:00"
    }

    const minutes = Math.floor(temps / 60)
    const secondes = Math.floor(temps) % 60

    return minutes + ":" +
        (secondes < 10 ? "0" : "") + secondes
}

async function jouer() {

    if (player === null) {
        return
    }

    if (player.paused) {

        lectureDemandee = true

        try {

            await player.play()

        } catch (erreur) {

            lectureDemandee = false

            bouton_jouer.textContent = '▶'

            console.error(
                "Impossible de lire la musique :",
                erreur
            )
        }

    } else {

        player.pause()

        bouton_jouer.textContent = '▶'
    }
}

function reculer() {

    if (player !== null) {

        player.currentTime =
            Math.max(0, player.currentTime - 10)
    }
}

function avancer() {

    if (player !== null && Number.isFinite(player.duration)) {

        player.currentTime =
            Math.min(player.duration, player.currentTime + 10)
    }
}

async function enregistrerEcoute() {

    if (ecouteComptee || requeteEnCours || player === null) {
        return
    }

    requeteEnCours = true

    const idPiste = player.dataset.idPiste

    const csrf = player.dataset.csrf

    const donnees = new URLSearchParams()

    donnees.append('id_piste', idPiste)
    donnees.append('csrf', csrf)

    try {

        const reponse = await fetch(
            'index.php?module=piste&action=ecouter',
            {
                method: 'POST',
                body: donnees
            }
        )

        if (!reponse.ok) {
            throw new Error("Erreur HTTP : " + reponse.status)
        }

        const resultat = await reponse.json()

        if (resultat.succes) {

            ecouteComptee = true

            if (nombre_ecoutes !== null) {
                nombre_ecoutes.textContent =
                    resultat.nombre_ecoutes
            }

        } else {
            console.error(resultat.message)
        }

    } catch (erreur) {
        console.error(
            "Erreur lors de l'enregistrement de l'écoute :",
            erreur
        )

    } finally {
        requeteEnCours = false
    }
}
