import { motion } from "framer-motion";

export default function CenterPile({ topCard }) {
    return (
        <div className="absolute top-[50%] left-[50%]">
            <motion.img
                key={topCard.id}
                src={topCard?.image}
                className="w-[62.28px] h-[94.78px] object-cover"
                initial={{ scale: 0.5 }}
                animate={{ scale: 1 }}
                transition={{ duration: 0.5 }}
            />
        </div>
    );
}
