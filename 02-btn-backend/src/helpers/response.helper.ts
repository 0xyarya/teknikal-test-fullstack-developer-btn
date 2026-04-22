import type { Response } from "express";

export const sendResponse = (res: Response, status: number, message: string, data: any = null) => {
    return res.status(status).json({
        status: status < 400 ? "success" : "error",
        message: message,
        ...(data && { data }) // Hanya tampil jika data ada
    });
};
