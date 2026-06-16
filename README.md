# Formaxo

Plateforme e-learning proposant des formations premium en ligne.

## Stack front-end

- **Vue 3** + **TypeScript** + **Vite**
- **Tailwind CSS v4** — design sombre, components shadcn-like (Reka UI)
- **Inertia.js** — SPA sans API, rendu côté serveur Laravel
- **Lucide** — icônes

## Pages publiques

| Route | Page |
|---|---|
| `/` | Accueil présentation |
| `/formations` | Catalogue des formations |
| `/formations/{slug}` | Détail d'une formation (achat, programme) |
| `/vip` | Offre abonnement illimité |
| `/contact` | Contact |

## Développement

```bash
npm run dev       # Lance le serveur Vite (HMR)
npm run build     # Build de production dans public/build/
npm run format    # Prettier — resources/
npm run lint      # ESLint
```

## Build

```bash
npm run build
```

Le dossier `public/build/` contient les assets compilés à déployer sur le serveur.
