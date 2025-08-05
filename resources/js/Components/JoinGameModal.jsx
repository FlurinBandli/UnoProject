import { useState, useRef, useEffect } from "react";
import { router } from "@inertiajs/react";
import axios from "axios";

export default function JoinGameModal({ isOpen, onClose }) {
    const [code, setCode] = useState(["", "", "", "", "", ""]);
    const [error, setError] = useState("");
    const inputsRef = useRef([]);

    useEffect(() => {
        if (isOpen) {
            setTimeout(() => inputsRef.current[0]?.focus(), 100);
        }
    }, [isOpen]);

    useEffect(() => {
        const handleKey = (e) => {
            if (e.key === "Escape") onClose();
        };
        window.addEventListener("keydown", handleKey);
        return () => window.removeEventListener("keydown", handleKey);
    }, [onClose]);

    const handleChange = (e, index) => {
        const value = e.target.value.toUpperCase();

        // Nur A-Z und 0-9 erlauben
        if (!/^[A-Z0-9]?$/.test(value)) return;

        const newCode = [...code];
        newCode[index] = value;
        setCode(newCode);

        // Refocus auf nächstes Feld wenn Input gegeben
        if (value && index < code.length - 1) {
            inputsRef.current[index + 1]?.focus();
        }
    };

    const handleKeyDown = (e, index) => {
        if (e.key === "Backspace") {
            const newCode = [...code];

            if (newCode[index]) {
                // Nur aktuelles Feld leeren
                newCode[index] = "";
                setCode(newCode);
            } else if (index > 0) {
                // Fokus nach Links verschieben
                inputsRef.current[index - 1]?.focus();
                newCode[index - 1]= "";
                setCode(newCode);
            }

            e.preventDefault(); // Kein doppeltes Löschen
        }
    };

    const handleJoin = async () => {
        const gameCode = code.join("");
        try {
            const res = await axios.post("/lobby/join", { code: gameCode });
            if (res.status === 200) {
                router.visit("/lobby");
            }
        } catch (err) {
            setError("Ungültiger oder abgelaufener Spielcode.");
        }
    };

    if (!isOpen) return null;

    return (
        <div className="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div className="relative w-[800px] h-[524px] bg-[#F4F9FF] rounded-[50px] p-10">
                <h2 className="text-[50px] font-semibold text-[#332F21] text-center font-bricolage">
                    Code eingeben
                </h2>

                <p className="text-[20px] leading-[30px] text-[#332F21] text-center mt-6 font-object tracking-wide">
                    Gib den Code von deinem Host hier ein, <br />
                    um dem Spiel beitreten zu können.
                </p>
                <div className="flex justify-center gap-4 mt-12">
                    {code.map((char, index) => (
                        <input
                            key={index}
                            ref={(el) => (inputsRef.current[index] = el)}
                            type="text"
                            maxLength={1}
                            value={char}
                            onChange={(e) => handleChange(e, index)}
                            onKeyDown={(e) => handleKeyDown(e, index)}
                            className="w-[60px] h-[70px] text-center text-4xl rounded bg-[#D9D9D9] rounded-[5px] text-[#332F21] font-object outline-none"
                        />
                    ))}
                </div>

                <div className="flex justify-center mt-12">
                    <button
                        onClick={handleJoin}
                        disabled={code.includes("")}
                        className={`w-[227px] h-[64px] bg-[#FBE122] text-[#000] text-[30px] font-object rounded shadow ${
                            code.includes("") ? "opacity-50 cursor-not-allowed" : "hover:bg-[#D9D9D9]"
                        }`}
                    >
                        Spiel beitreten
                    </button>
                </div>

                {error && (
                    <p className="text-red-500 text-center text-sm mt-4">
                        {error}
                    </p>
                )}

                <button
                    onClick={onClose}
                    className="absolute top-6 right-6 text-2xl text-gray-500 hover:text-gray-800"
                >
                    X
                </button>
            </div>
        </div>
    );
}