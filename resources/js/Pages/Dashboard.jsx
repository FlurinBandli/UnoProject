import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import GameTable from "../Game/GameTable";
import JoinGameModal from "@/Components/JoinGameModal";
import { useState } from "react";

export default function Dashboard(props) {
    const [showJoin, setShowJoin] = useState(false);
    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            header={
                <div className="flex justify-between items-center">
                    <h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        Dashboard
                    </h2>
                    <button
                        onClick={() => setShowJoin(true)}
                        className="absolute bottom-6 left-6 bg-yellow-400 text-black px-4 py-2 rounded shadow hover:bg-yellow-300"
                    >
                        Code eingeben
                    </button>
                </div>
            }
        >
            <Head title="Dashboard" />
            <div className="p-6 space-y-4">
                <GameTable />
                <JoinGameModal isOpen={showJoin} onClose={() => setShowJoin(false)} />
            </div>
        </AuthenticatedLayout>
    );
}
