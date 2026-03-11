<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre rendez-vous</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

        <!-- Header -->
        <div style="background: #3490dc; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">Pro Contact</h1>
        </div>

        <!-- Body -->
        <div style="padding: 30px;">
            <h2 style="color: #333;">Bonjour {{ $rendezVous->contact->prenom }},</h2>

            <p style="color: #555; line-height: 1.6;">
                Vous avez un rendez-vous prévu :
            </p>

            <div style="background: #f8f9fa; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <p style="margin: 5px 0;"><strong>Date :</strong> {{ $rendezVous->date_heure->format('d/m/Y') }}</p>
                <p style="margin: 5px 0;"><strong>Heure :</strong> {{ $rendezVous->date_heure->format('H:i') }}</p>
                @if($rendezVous->activite)
                    <p style="margin: 5px 0;"><strong>Activité :</strong> {{ $rendezVous->activite->nom }}</p>
                @endif
                @if($rendezVous->lieu)
                    <p style="margin: 5px 0;"><strong>Lieu :</strong> {{ $rendezVous->lieu }}</p>
                @endif
            </div>

            <!-- Portal Link Button -->
            <div style="text-align:center; margin: 30px 0;">
                <a href="{{ $portalLink }}"
                   style="background:#3490dc; color:white; padding:12px 24px;
                          border-radius:6px; text-decoration:none; font-size:16px; display: inline-block;">
                    Voir mon rendez-vous
                </a>
            </div>

            <p style="color:#666; font-size:12px; text-align:center;">
                Ce lien est personnel. Ne le partagez pas.
            </p>
        </div>

        <!-- Footer -->
        <div style="background: #f8f9fa; padding: 15px; text-align: center; color: #999; font-size: 12px;">
            Propulsé par Pro Contact
        </div>
    </div>
</body>
</html>
