import { Product } from "../entities/product.entity.js";
import { type CreateProductRequest, type UpdateProductRequest } from "../request/product.request.js";
export declare class ProductService {
    private static repo;
    static getAll(): Promise<Product[]>;
    static create(data: CreateProductRequest): Promise<Product>;
    static update(id: number, data: UpdateProductRequest): Promise<Product | null>;
    static delete(id: number): Promise<boolean>;
}
//# sourceMappingURL=product.service.d.ts.map