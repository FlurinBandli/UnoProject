import { useState, useEffect, useRef } from "react";
import axios from "axios";
import { router } from "@inertiajs/react";

export default function CreateLobbyModal({ isOpen, onClose }) {
    const [name, setName] = useState("");
    const [error, setError] = useState("");
    const inputRef = useRef(null);
    const modalRef = useRef(null);

    useEffect(() => {
        if (isOpen) {
            setTimeout(() => {
                inputRef.current?.focus();
            }, 100);
        }
    }, [isOpen]);

    useEffect(() => {
        const handleKey = (e) => {
            if (e.key === "Escape") onClose();
        };
        window.addEventListener("keydown", handleKey);
        return () => window.removeEventListener("keydown", handleKey);
    }, [onClose]);

    useEffect(() => {
        function handleClickOutside(event) {
            if (modalRef.current && !modalRef.current.contains(event.target)) {
                onClose();
            }
        }

        if (isOpen) {
            document.addEventListener("mousedown", handleClickOutside);
        }
        return () => {
            document.removeEventListener("mousedown", handleClickOutside);
        };
    }, [isOpen, onclose]);

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            const res = await axios.post("/lobby", {
                lobbyName: name,
                maxPlayers: 4
            });
            if (res.status === 200 ||res.status === 302) {
                router.visit(res.request.responseURL);
            }
        } catch (err) {
            setError("Lobby konnte nicht erstellt werden.");
        }
    };

    if (!isOpen) return null;

    const isButtonEnabled = name.trim().length > 0;

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
            <div
                ref={modalRef}
                className="relative w-[800px] h-[524px] rounded-[50px] p-10"
            >
                <div className="relative w-[800px] h-[524px] bg-[#F4F9FF] rounded-[50px] p-10 flex flex-col items-center justify-center">
                    <h2 className="text-[50px] font-semibold text-[#332F21] text-center font-bricolage mb-6">
                        Lobby erstellen
                    </h2>
                    <p className="text-[20px] leading-[30px] text-[#332F21] text-center font-object mb-8">
                        Gib den Namen deiner Lobby ein, um ein Spiel zu hosten.
                    </p>

                    <form
                        onSubmit={handleSubmit}
                        className="flex flex-col items-center gap-6 w-full"
                    >
                        <input
                            ref={inputRef}
                            type="text"
                            placeholder="Lobby-Name"
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            className="w-[60%] h-[60px] rounded bg-[#D9D9D9] text-[#322F21] text-xl font-object text-center placeholder-[#6B6B6B] outline-none"
                            required
                        />

                        <div className="flex justify-center mt-12">
                            <button
                                type="submit"
                                disabled={!isButtonEnabled}
                                className={isButtonEnabled ? "hover:scale-105 transition-transform" : "opacity-50 cursor-not-allowed"}
                            >
                                <img
                                    src="/images/create-lobby-button.png"
                                    alt="Lobby erstellen"
                                />
                            </button>
                        </div>

                        {error && (
                            <p className="text-red-500 font-object text-sm mt-2">{error}</p>
                        )}
                    </form>

                    <button
                        onClick={onClose}
                        className="absolute top-6 right-6 text-2xl text-gray-500 hover:text-gray-800"
                    >
                        X
                    </button>
                </div>
            </div>
        </div>
    );
}
