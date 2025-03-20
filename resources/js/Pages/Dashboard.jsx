import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import { motion } from "framer-motion";
import { useState } from "react";

export default function Dashboard(props) {
    const [centerCard, setCenterCard] = useState(2);
    const [flipCard, setFlipCard] = useState(false);

    const positions = [-600, -300, 0, 300, 600];

    const handleClick = (index) => {
        if (index !== centerCard) {
            setCenterCard(index);
            setFlipCard(true);
        }
    };

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            header={
                <h2 className="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />
            <div className="relative flex justify-center items-center h-screen">
                <motion.button
                    className="bg-red-500 absolute top-5 right-5 px-5 py-2"
                    onClick={() => {
                        setCenterCard(2);
                        setFlipCard(false);
                    }}
                >
                    Reset
                </motion.button>
                {positions.map((pos, index) => (
                    <motion.div
                        key={index}
                        onClick={() => handleClick(index)}
                        className="absolute"
                        initial={{ x: pos, rotateY: 0 }}
                        animate={{
                            x: index === centerCard ? 0 : pos,
                            rotateY: index === centerCard && flipCard ? 180 : 0,
                        }}
                        transition={{ duration: 0.5 }}
                        style={{ zIndex: index === centerCard ? 1 : 0 }}
                    >
                        <motion.button
                            className="bg-blue-500 hover:bg-blue-700 text-white font-bold w-[200px] h-[300px]"
                            whileHover={{ scale: 1.1 }}
                            whileTap={{ scale: 0.9 }}
                        >
                            <motion.img
                                src={
                                    (flipCard && index === centerCard) ||
                                    index === 2
                                        ? "/images/uno_back.png"
                                        : "/images/uno_front.png"
                                }
                                className="w-full h-full object-cover"
                                style={{
                                    transform:
                                        flipCard && index === centerCard
                                            ? "scaleX(-1)"
                                            : 0,
                                }}
                            />
                        </motion.button>
                    </motion.div>
                ))}
            </div>
        </AuthenticatedLayout>
    );
}
