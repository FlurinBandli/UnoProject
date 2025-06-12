import { motion } from "framer-motion";
import { useState } from "react";

export default function Card({ image, isFaceup }) {
    const [isPlayed, setIsPlayed] = useState(false);
    const handleClick = () => {
        setIsPlayed(true);
    };
    return (
        <motion.div
            initial={{ x: 0, y: 0, scale: 1 }}
            animate={isPlayed ? { x: 0, y: -300 } : {}}
            transition={{ duration: 0.5 }}
            onClick={handleClick}
        >
            <div className="w-[min(5vw)] h-auto">
                <motion.img
                    src={isFaceup ? image : "/images/uno_back.png"}
                    className="w-full h-full object-cover"
                />
            </div>
        </motion.div>
    );
}
