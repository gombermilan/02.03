export default function FelszerelesCard({ felszereles }) {
  const { nev, suly, kategoria } = felszereles;

  return (
    <div style={{ border: "1px solid #ccc", padding: "1rem", marginBottom: "1rem" }}>
      <h2>{nev}</h2>
      <p><strong>Súly:</strong> {suly} kg</p>

      <h3>Kategória</h3>
      <p>{kategoria.nev}</p>

      <img
        src={`/images/${kategoria.img}`}
        alt={kategoria.nev}
        width="120"
      />
    </div>
  );
}