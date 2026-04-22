import type { NextFunction, Request, Response } from "express";
import { ZodError } from "zod";
import { ResponseError } from "./response-error.js";
import { logger } from "../app/logger.js";

export const errorMiddleware = async (error: Error, req: Request, res: Response, next: NextFunction) => {
    logger.info("=========================== Error Middleware ===========================");
    logger.error(error)
    if (error instanceof ZodError) {
        logger.info(" =========================== Zod Error 400 ===========================");

        const formattedErrors = error.flatten().fieldErrors;

        res.status(400).json({
            error: true,
            code: 'Zod',
            message: "Validation Error",
            errors: formattedErrors
        });
    } else if (error instanceof ResponseError) {
        // ... kode ResponseError Anda
        res.status(error.status).json({
            errors: error.message,
        });
    } else {
        // ... kode Error 500 Anda
        res.status(500).json({
            errors: error.message,
        });
    }
};
