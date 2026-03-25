import DashboardPage from "./pages/DashboardPage";
import "./style.css";

export default function App() {
  const navigate = (route = "") => {
    const normalized = String(route || "").replace(/^#\/?/, "");

    if (!normalized || normalized === "dashboard") {
      window.location.href = "admin.php?page=krefrm_forms#dashboard";
      return;
    }

    window.location.href = `admin.php?page=krefrm_forms#${normalized}`;
  };

  return <DashboardPage navigate={navigate} />;
}
