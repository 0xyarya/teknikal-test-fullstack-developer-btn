import type { NextFunction, Request, Response } from "express";
import { ProductService } from "../services/product.service.js";
import { sendResponse } from "../helpers/response.helper.js";
import { formatProductResponse, ProductSchema, type CreateProductRequest, type UpdateProductRequest } from "../request/product.request.js";
import { ResponseError } from "../errors/response-error.js";

export class ProductController {
    static async getAll(_req: Request, res: Response) {
        try {
            const products = await ProductService.getAll();
            const formattedData = products.map(formatProductResponse);
            return sendResponse(res, 200, "Get Products successfully", formattedData);
        } catch (error) {
            return sendResponse(res, 500, "Failed to get products");
        }
    }

    static async create(req: Request, res: Response, next: NextFunction) {
        try {
            const requestData = req.body as CreateProductRequest;
            const product = await ProductService.create(requestData);

            return res.status(201).json({
                status: "success",
                message: "Product created successfully",
                data: formatProductResponse(product)
            });
        } catch (error) {
            next(error); // Lempar ke Error Middleware
        }
    }

    static async update(req: Request, res: Response, next: NextFunction) {
        try {
            const id = Number(req.params["id"] || "0");
            const requestData = req.body as UpdateProductRequest;

            const product = await ProductService.update(id, requestData);

            if (!product) throw new ResponseError(404, "Product not found");

            return res.status(200).json({
                status: "success",
                message: "Product updated successfully",
                data: formatProductResponse(product)
            });
        } catch (error) {
            next(error);
        }
    }

    static async delete(req: Request, res: Response) {
        try {
            const id = Number(req.params["id"] || "0");
            const success = await ProductService.delete(id);
            if (!success) return sendResponse(res, 404, "Product not found");
            return sendResponse(res, 200, "Product deleted successfully");
        } catch (error) {
            return sendResponse(res, 500, "Failed to delete product");
        }
    }
}
