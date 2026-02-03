import { useEffect, useState } from "react";
import FelszerelesCard from "../components/FelszerelesCard";

export default function FelszerelesekPage() {
  const [felszerelesek, setFelszerelesek] = useState([]);

  useEffect(() => {
    fetch("http://localhost:8000/api/felszerelesek")
      .then(res => res.json())
      .then(data => setFelszerelesek(data))
      .catch(err => console.error(err));
  }, []);

  return (
    <div>
      <h1>Felszerelések</h1>

      {felszerelesek.map(f =>
        <FelszerelesCard key={f.id} felszereles={f} />
      )}
    </div>
  );
}