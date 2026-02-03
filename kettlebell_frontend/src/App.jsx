import { BrowserRouter, Routes, Route } from "react-router-dom";
import FelszerelesekPage from "../pages/FelszerelesekPage";

export default function AppRouter() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/felszerelesek" element={<FelszerelesekPage />} />
      </Routes>
    </BrowserRouter>
  );
}