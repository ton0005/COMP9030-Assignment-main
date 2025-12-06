// artworks.js
export let artworks = [
  {
    id: 1,
    title: "Artwork 1",
    type: "Painting",
    date: "2025-08-01",
    status: "Approved",
    submission: "Submitted",
    artist: "John Doe",
    image: "https://placehold.co/360x220",
    coords: [-33.8688, 151.2093],        // exact coordinates
    generalCoords: [-33.8, 151.2],      // approximate for sensitive sites
    sensitive: false,
    hideOnMap: false,
    featured: true
  },
  {
    id: 2,
    title: "Artwork 2",
    type: "Digital",
    date: "2025-08-05",
    status: "Pending",
    submission: "Draft",
    artist: "Jane Smith",
    image: "https://placehold.co/360x220",
    coords: [-23.6980, 133.8807],
    generalCoords: [-23.7, 133.9],
    sensitive: true,
    hideOnMap: false,
    featured: true
  }
];

// Utility to add artwork
export function addArtwork(artwork) {
  artworks.push(artwork);
}
