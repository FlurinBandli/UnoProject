import { motion } from "framer-motion";

export default function Card({ image, isFaceup }) {
    return (
        <motion.div>
            <motion.img
                src={isFaceup ? image : "/images/uno_back.png"}
                className="w-full h-full object-cover"
            />
        </motion.div>
    );
}
