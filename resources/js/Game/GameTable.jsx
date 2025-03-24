import { useState } from "react";
import PlayerHand from "./PlayerHand";
import CenterPile from "./CenterPile";

export default function GameTable() {
    const [centerCard, setCenterCard] = useState({
        id: 1,
        image: "/images/uno_front.png",
    });
    return (
        <div className="flex flex-col justify-center items-center h-screen">
            <div className="relative grid grid-cols-3 grid-rows-3 gap-4 w-full min-w-[700px] max-w-[90vw] aspect-[4/3]">
                <div className="flex justify-center items-end row-start-1 col-start-2 ">
                    <PlayerHand position="top" />
                </div>
                <div
                    className="flex justify-center items-center row-start-2 col-start-3"
                    style={{ transform: "rotate(270deg)" }}
                >
                    <PlayerHand position="right" />
                </div>
                <div
                    className="flex justify-center items-center row-start-2 col-start-1"
                    style={{ transform: "rotate(90deg)" }}
                >
                    <PlayerHand position="left" />
                </div>
                <div className="flex justify-center items-start row-start-3 col-start-2">
                    <PlayerHand position="bottom" />
                </div>
                <div className="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full">
                    <div className="relative flex justify-center items-center">
                        <div
                            className="absolute"
                            style={{
                                transform: "rotate(45deg)",
                                left: "calc(50% - 13vw)",
                                top: "-16vh",
                            }}
                        >
                            <img
                                src="/images/uno_back.png"
                                className="w-[min(5vw)] h-auto"
                            />
                        </div>

                        <div className="relative flex justify-center items-center">
                            <div
                                className="absolute"
                                style={{
                                    left: "calc(50% - 3vw)",
                                    top: "-10vh",
                                }}
                            >
                                <CenterPile topCard={centerCard} />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
