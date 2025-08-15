import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import GameTable from "../Game/GameTable";
import JoinGameModal from "@/Components/JoinLobbyModal";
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
