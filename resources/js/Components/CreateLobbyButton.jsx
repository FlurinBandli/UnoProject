export default function CreateLobbyButton({ onClick }) {
    return (
        <button
            onClick={onClick}
        >
            {/* Icon */}
            <img
                src="/images/create-lobby.png"
                alt="Lobby erstellen"
            />
        </button>
    );
}