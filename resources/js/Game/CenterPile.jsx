import { motion } from "framer-motion";

export default function CenterPile({ topCard }) {
    return (
        <div className="w-[min(5vw)] h-auto">
            <motion.img
                key={topCard.id}
                src={topCard?.image}
                initial={{ scale: 0.5 }}
                animate={{ scale: 1 }}
                transition={{ duration: 0.5 }}
                className="w-full h-auto"
            />
        </div>
    );
}
