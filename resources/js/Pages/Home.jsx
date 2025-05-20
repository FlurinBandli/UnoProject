import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'; // Import the correct layout component
import { Head } from '@inertiajs/react';
import { router } from '@inertiajs/react';

export default function Home({ auth }) { // `auth` prop is passed by Inertia
    const createLobby = () => {
        router.post(route('lobby.store'));
    };

    return (
        <AuthenticatedLayout
            auth={auth}
            header={<h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Home</h2>}
        >
            <Head title="Home" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            You're logged in!

                            {auth.user && ( // Check if user exists before accessing name
                                <p>Welcome, {auth.user.name}!</p>
                            )}

                            <div className="mt-6">
                                <button
                                    onClick={createLobby}
                                    className="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Create Lobby
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
