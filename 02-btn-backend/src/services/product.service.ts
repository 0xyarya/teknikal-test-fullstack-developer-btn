import { AppDataSource } from "../data-source.js";
import { Product } from "../entities/product.entity.js";
import { ProductSchema, ProductUpdateSchema, type CreateProductRequest, type UpdateProductRequest } from "../request/product.request.js";

export class ProductService {
    private static repo = AppDataSource.getRepository(Product);

    static getAll() {
        return this.repo.find({ order: { id: "ASC" } });
    }

    static create(data: CreateProductRequest) {
        const validatedData = ProductSchema.parse(data);
        const product = this.repo.create(validatedData);
        return this.repo.save(product);
    }

    static async update(id: number, data: UpdateProductRequest) {
        const validatedData = ProductUpdateSchema.parse(data);
        const updateData = Object.fromEntries(
            Object.entries(validatedData).filter(([_, value]) => value !== undefined)
        );
        await this.repo.update(id, updateData);
        return this.repo.findOneBy({ id });
    }

    static async delete(id: number) {
        const result = await this.repo.delete(id);
        return result.affected !== 0;
    }
}